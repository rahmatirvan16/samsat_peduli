<?php

namespace App\Http\Controllers\Bpka;

use App\Helpers\NotifikasiHelper;
use App\Http\Controllers\Controller;
use App\Models\WajibPajak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'pending');

        $validTabs = ['pending', 'pengajuan_ulang', 'terdaftar_sirehsos', 'belum_tersirehsos', 'ditolak'];
        if (!in_array($tab, $validTabs)) {
            $tab = 'pending';
        }

        // Counts for each tab
        $tabCounts = [
            'pending' => WajibPajak::where('status_verifikasi', 'pending')->count(),
            'pengajuan_ulang' => WajibPajak::where('status_verifikasi', 'pengajuan_ulang')->count(),
            'terdaftar_sirehsos' => WajibPajak::where('status_verifikasi', 'terdaftar_sirehsos')->count(),
            'belum_tersirehsos' => WajibPajak::where('status_verifikasi', 'belum_tersirehsos')->count(),
            'ditolak' => WajibPajak::where('status_verifikasi', 'ditolak')->count(),
        ];

        // Query based on tab
        $query = WajibPajak::with(['user'])
            ->where('status_verifikasi', $tab);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $wajibPajaks = $query->latest()->paginate(10)->withQueryString();

        return view('bpka.verifikasi', compact('wajibPajaks', 'tab', 'tabCounts'));
    }

    public function show(WajibPajak $wajibPajak): View
    {
        $wajibPajak->load(['user', 'kendaraans', 'pajakKendaraans.kendaraan']);

        $tab = request('tab', 'pending');

        return view('bpka.verifikasi-detail', compact('wajibPajak', 'tab'));
    }

    public function verifikasi(Request $request, WajibPajak $wajibPajak): RedirectResponse
    {
        $validated = $request->validate([
            'status_verifikasi' => 'required|in:terdaftar_sirehsos,belum_tersirehsos,ditolak',
            'catatan' => 'nullable|string|max:500',
        ]);

        // Validasi: status baru harus berbeda dari status saat ini
        if ($validated['status_verifikasi'] === $wajibPajak->status_verifikasi) {
            return back()->withErrors(['status_verifikasi' => 'Status baru harus berbeda dari status saat ini.'])->withInput();
        }

        // Validasi: transisi status yang diizinkan
        $allowedTransitions = [
            'pending' => ['terdaftar_sirehsos', 'belum_tersirehsos', 'ditolak'],
            'pengajuan_ulang' => ['terdaftar_sirehsos', 'belum_tersirehsos', 'ditolak'],
            'terdaftar_sirehsos' => ['belum_tersirehsos', 'ditolak'],
            'belum_tersirehsos' => ['terdaftar_sirehsos', 'ditolak'],
            'ditolak' => ['terdaftar_sirehsos', 'belum_tersirehsos'],
        ];

        $currentStatus = $wajibPajak->status_verifikasi;
        $newStatus = $validated['status_verifikasi'];

        if (!in_array($newStatus, $allowedTransitions[$currentStatus] ?? [])) {
            return back()->withErrors(['status_verifikasi' => 'Transisi status tidak valid.'])->withInput();
        }

        $wajibPajak->update([
            'status_verifikasi' => $newStatus,
            'bpka_id' => auth()->id(),
            'verified_at' => now(),
            'catatan_verifikasi' => $validated['catatan'] ?? null,
        ]);

        switch ($newStatus) {
            case 'terdaftar_sirehsos':
                $wajibPajak->pajakKendaraans()->update(['status' => 'menunggu_donasi']);

                NotifikasiHelper::kirimKeSemuaCsr(
                    'verifikasi',
                    'Wajib Pajak Terverifikasi',
                    "Wajib Pajak {$wajibPajak->nama_lengkap} telah terverifikasi dan terdaftar di SIREHSOS. Silakan berikan donasi."
                );

                NotifikasiHelper::kirim(
                    $wajibPajak->user_id,
                    'verifikasi',
                    'Verifikasi Berhasil',
                    "Selamat! Data Anda telah terverifikasi dan terdaftar di SIREHSOS."
                );
                break;

            case 'belum_tersirehsos':
                NotifikasiHelper::kirim(
                    $wajibPajak->user_id,
                    'verifikasi',
                    'Status Verifikasi Diperbarui',
                    "Data Anda saat ini berstatus belum terdaftar di SIREHSOS. Silakan lengkapi data atau hubungi BPKA."
                );
                break;

            case 'ditolak':
                NotifikasiHelper::kirim(
                    $wajibPajak->user_id,
                    'verifikasi',
                    'Verifikasi Ditolak',
                    "Verifikasi data Anda ditolak. Alasan: " . ($validated['catatan'] ?? 'Tidak ada keterangan.')
                );
                break;
        }

        return redirect()->route('bpka.verifikasi', ['tab' => $newStatus])
            ->with('success', 'Status verifikasi berhasil diperbarui.');
    }
}
