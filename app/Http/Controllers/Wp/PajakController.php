<?php

namespace App\Http\Controllers\Wp;

use App\Helpers\NotifikasiHelper;
use App\Http\Controllers\Controller;
use App\Models\PajakKendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PajakController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $wajibPajak = $user->wajibPajak;

        if (!$wajibPajak) {
            return view('wp.pajak-saya', ['pajaks' => collect()]);
        }

        $query = $wajibPajak->pajakKendaraans()->with(['kendaraan']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sembunyikan tagihan yang sudah kadaluarsa dan belum lunas
        $query->where(function ($q) {
            $q->whereIn('status', ['lunas', 'donasi_diterima'])
              ->orWhereNull('masa_berlaku_pembayaran')
              ->orWhere('masa_berlaku_pembayaran', '>=', now()->startOfDay());
        });

        $pajaks = $query->latest()->paginate(10)->withQueryString();

        // Cari pajak yang masa berlakunya segera habis (untuk banner warning)
        $pajakSegera = $wajibPajak->pajakKendaraans()
            ->with(['kendaraan'])
            ->whereNotIn('status', ['lunas', 'donasi_diterima'])
            ->whereNotNull('masa_berlaku_pembayaran')
            ->whereDate('masa_berlaku_pembayaran', '>=', now()->startOfDay())
            ->whereDate('masa_berlaku_pembayaran', '<=', now()->addDays(7))
            ->get();

        return view('wp.pajak-saya', compact('pajaks', 'pajakSegera'));
    }

    public function edit(PajakKendaraan $pajakKendaraan): View
    {
        $user = auth()->user();
        $wajibPajak = $user->wajibPajak;

        if (!$wajibPajak || $pajakKendaraan->wajib_pajak_id !== $wajibPajak->id) {
            abort(403);
        }

        if (!in_array($pajakKendaraan->status, ['belum_bayar', 'menunggu_donasi'])) {
            return redirect()->route('wp.pajak-saya')
                ->with('error', 'Pengajuan pajak ini sudah diproses dan tidak dapat diubah.');
        }

        $pajakKendaraan->load(['kendaraan']);

        return view('wp.pajak-edit', compact('pajakKendaraan', 'wajibPajak'));
    }

    public function update(Request $request, PajakKendaraan $pajakKendaraan)
    {
        $user = auth()->user();
        $wajibPajak = $user->wajibPajak;

        if (!$wajibPajak || $pajakKendaraan->wajib_pajak_id !== $wajibPajak->id) {
            abort(403);
        }

        if (!in_array($pajakKendaraan->status, ['belum_bayar', 'menunggu_donasi'])) {
            return redirect()->route('wp.pajak-saya')
                ->with('error', 'Pengajuan pajak ini sudah diproses dan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'nomor_polisi' => 'required|string|max:20',
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'metode_pembayaran' => 'required|in:donasi,sendiri',
            'foto_stnk' => 'nullable|file|mimes:jpg,jpeg,png|max:5120',
            'foto_nota_pajak' => 'nullable|file|mimes:jpg,jpeg,png|max:5120',
            'alamat_lokasi' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        // Handle nomor_polisi uniqueness: exclude current kendaraan
        $request->validate([
            'nomor_polisi' => 'unique:kendaraans,nomor_polisi,' . $pajakKendaraan->kendaraan_id,
        ]);

        // Validate mime types for uploaded files
        $allowedMimeTypes = ['image/jpeg', 'image/png'];
        foreach (['foto_stnk', 'foto_nota_pajak'] as $fileField) {
            if ($request->hasFile($fileField)) {
                $file = $request->file($fileField);
                if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors([$fileField => 'Tipe file tidak diizinkan. Hanya JPG dan PNG yang diperbolehkan.']);
                }
            }
        }

        DB::transaction(function () use ($validated, $request, $pajakKendaraan, $wajibPajak) {
            // Update kendaraan data
            $kendaraanUpdate = [
                'nomor_polisi' => strtoupper($validated['nomor_polisi']),
                'jenis_kendaraan' => $validated['jenis_kendaraan'],
            ];

            if ($request->hasFile('foto_stnk')) {
                $kendaraanUpdate['foto_stnk_path'] = $request->file('foto_stnk')->store('uploads', 'local');
            }

            $pajakKendaraan->kendaraan->update($kendaraanUpdate);

            // Update pajak data (nota + location per pengajuan)
            $pajakUpdate = [];

            if ($request->hasFile('foto_nota_pajak')) {
                $pajakUpdate['notice_path'] = $request->file('foto_nota_pajak')->store('uploads', 'local');
            }

            $pajakUpdate['latitude'] = $validated['latitude'];
            $pajakUpdate['longitude'] = $validated['longitude'];
            $pajakUpdate['alamat_lokasi'] = $validated['alamat_lokasi'];
            $pajakUpdate['jenis_pembayaran'] = $validated['metode_pembayaran'] === 'donasi' ? 'csr_bayar' : null;

            $pajakKendaraan->update($pajakUpdate);
        });

        return redirect()->route('wp.pajak-saya')
            ->with('success', 'Data pengajuan pajak berhasil diperbarui.');
    }

    public function uploadBuktiBayar(Request $request, PajakKendaraan $pajakKendaraan)
    {
        $user = auth()->user();
        $wajibPajak = $user->wajibPajak;

        if (!$wajibPajak || $pajakKendaraan->wajib_pajak_id !== $wajibPajak->id) {
            abort(403);
        }

        if (!$pajakKendaraan->canUploadBuktiBayar()) {
            return redirect()->route('wp.pajak-saya')
                ->with('error', 'Tidak dapat mengupload bukti pembayaran untuk pengajuan ini.');
        }

        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png|max:5120',
        ]);

        $allowedMimeTypes = ['image/jpeg', 'image/png'];
        $file = $request->file('bukti_pembayaran');
        if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
            return redirect()->back()
                ->withErrors(['bukti_pembayaran' => 'Tipe file tidak diizinkan. Hanya JPG dan PNG yang diperbolehkan.']);
        }

        $filePath = $file->store('uploads', 'local');
        $isGanti  = $pajakKendaraan->status === 'menunggu_konfirmasi';

        $pajakKendaraan->update([
            'status'                => 'menunggu_konfirmasi',
            'jenis_pembayaran'      => 'sendiri_bayar',
            'bukti_pembayaran_path' => $filePath,
            'tanggal_pembayaran'    => now(),
        ]);

        if (! $isGanti) {
            NotifikasiHelper::kirimKeBpka(
                'pembayaran',
                'Bukti Pembayaran Baru',
                'Wajib Pajak ' . $wajibPajak->nama_lengkap . ' mengupload bukti pembayaran untuk kendaraan ' . $pajakKendaraan->kendaraan->nomor_polisi . '.'
            );
        }

        $pesan = $isGanti
            ? 'Bukti pembayaran berhasil diganti. Menunggu konfirmasi BPKA.'
            : 'Bukti pembayaran berhasil diupload. Menunggu konfirmasi BPKA.';

        return redirect()->route('wp.pajak-saya')->with('success', $pesan);
    }

}
