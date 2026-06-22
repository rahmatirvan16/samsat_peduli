<?php

namespace App\Http\Controllers\Wp;

use App\Http\Controllers\Controller;
use App\Helpers\NotifikasiHelper;
use App\Models\Kendaraan;
use App\Models\PajakKendaraan;
use App\Models\WajibPajak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AjukanPajakController extends Controller
{
    public function create(Request $request): View
    {
        $user = auth()->user();
        $wajibPajak = $user->wajibPajak;

        if (!$wajibPajak) {
            return redirect()->route('wp.pendaftaran')
                ->with('error', 'Silakan lengkapi pendaftaran terlebih dahulu.');
        }

        return view('wp.ajukan-pajak', compact('wajibPajak'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $wajibPajak = $user->wajibPajak;

        if (!$wajibPajak) {
            return redirect()->route('wp.pendaftaran')
                ->with('error', 'Silakan lengkapi pendaftaran terlebih dahulu.');
        }

        $validated = $request->validate([
            'nomor_polisi' => 'required|string|max:20|unique:kendaraans,nomor_polisi',
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'foto_stnk' => 'required|file|mimes:jpg,jpeg,png|max:5120',
            'foto_nota_pajak' => 'required|file|mimes:jpg,jpeg,png|max:5120',
            'metode_pembayaran' => 'required|in:donasi,sendiri',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'alamat_lokasi' => 'nullable|string',
            'provinsi_id' => 'nullable|string',
            'kabupaten_id' => 'nullable|string',
            'kecamatan_id' => 'nullable|string',
            'desa_id' => 'nullable|string',
        ]);

        // Validate mime types
        $allowedMimeTypes = ['image/jpeg', 'image/png'];
        foreach (['foto_stnk', 'foto_nota_pajak'] as $fileField) {
            $file = $request->file($fileField);
            if ($file && !in_array($file->getMimeType(), $allowedMimeTypes)) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors([$fileField => 'Tipe file tidak diizinkan. Hanya JPG dan PNG yang diperbolehkan.']);
            }
        }

        // Store file paths
        $fotoStnkPath = $request->file('foto_stnk')->store('uploads', 'local');
        $fotoNotaPath = $request->file('foto_nota_pajak')->store('uploads', 'local');

        // Set jenis_pembayaran based on metode choice
        $jenisPembayaran = $validated['metode_pembayaran'] === 'donasi' ? 'csr_bayar' : null;

        DB::transaction(function () use ($validated, $wajibPajak, $fotoNotaPath, $fotoStnkPath, $jenisPembayaran) {
            // Always create new vehicle (STNK upload required)
            $kendaraan = Kendaraan::create([
                'wajib_pajak_id' => $wajibPajak->id,
                'nomor_polisi' => strtoupper($validated['nomor_polisi']),
                'jenis_kendaraan' => $validated['jenis_kendaraan'],
                'foto_stnk_path' => $fotoStnkPath,
            ]);

            // Auto-set status: if WP is already verified, skip to menunggu_donasi
            $status = $wajibPajak->status_verifikasi === 'terdaftar_sirehsos'
                ? 'menunggu_donasi'
                : 'belum_bayar';

            PajakKendaraan::create([
                'wajib_pajak_id' => $wajibPajak->id,
                'kendaraan_id' => $kendaraan->id,
                'notice_path' => $fotoNotaPath,
                'status' => $status,
                'jenis_pembayaran' => $jenisPembayaran,
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'alamat_lokasi' => $validated['alamat_lokasi'] ?? null,
            ]);
        });

        NotifikasiHelper::kirimKeBpka(
            'pajak_baru',
            'Pengajuan Pajak Baru',
            'Wajib Pajak ' . $wajibPajak->nama_lengkap . ' mengajukan pajak baru untuk kendaraan ' . strtoupper($validated['nomor_polisi']) . '.'
        );

        return redirect()->route('wp.dashboard')
            ->with('success', 'Pengajuan pajak berhasil dikirim. Menunggu proses selanjutnya.');
    }
}
