<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\NotifikasiHelper;
use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\PajakKendaraan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PembayaranDonasiController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'bayar_sendiri');

        $validTabs = ['bayar_sendiri', 'menunggu_donasi', 'verifikasi_donasi', 'lunas'];
        if (!in_array($tab, $validTabs)) {
            $tab = 'bayar_sendiri';
        }

        $tabCounts = [
            'bayar_sendiri'     => PajakKendaraan::where('status', '!=', 'lunas')
                ->whereNotIn('status', ['lunas', 'donasi_diterima'])
                ->where(function ($q) {
                    $q->whereNull('jenis_pembayaran')
                      ->orWhere('jenis_pembayaran', 'sendiri_bayar');
                })
                ->count(),
            'menunggu_donasi'   => PajakKendaraan::where('status', 'menunggu_donasi')
                ->where('jenis_pembayaran', 'csr_bayar')
                ->count(),
            'verifikasi_donasi' => Donasi::where('status', 'pending')->count(),
            'lunas'             => PajakKendaraan::whereIn('status', ['lunas', 'donasi_diterima'])->count(),
        ];

        $pajaks  = collect();
        $donasis = collect();

        if ($tab === 'verifikasi_donasi') {
            $query = Donasi::with(['wajibPajak', 'csrUser', 'perusahaan', 'pajakKendaraan.kendaraan'])
                ->where('status', 'pending');

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->whereHas('wajibPajak', function ($q2) use ($search) {
                        $q2->where('nama_lengkap', 'like', "%{$search}%")
                           ->orWhere('nik', 'like', "%{$search}%");
                    });
                });
            }

            $donasis = $query->latest()->paginate(10)->withQueryString();
        } else {
            $query = PajakKendaraan::with(['wajibPajak', 'kendaraan']);

            if ($tab === 'menunggu_donasi') {
                $query->where('status', 'menunggu_donasi')
                      ->where('jenis_pembayaran', 'csr_bayar');
            } elseif ($tab === 'bayar_sendiri') {
                $query->whereNotIn('status', ['lunas', 'donasi_diterima'])
                      ->where(function ($q) {
                          $q->whereNull('jenis_pembayaran')
                            ->orWhere('jenis_pembayaran', 'sendiri_bayar');
                      });
            } else {
                // lunas — termasuk donasi_diterima lama
                $query->whereIn('status', ['lunas', 'donasi_diterima']);
            }

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function ($q) use ($search) {
                    $q->whereHas('wajibPajak', function ($q2) use ($search) {
                        $q2->where('nama_lengkap', 'like', "%{$search}%")
                           ->orWhere('nik', 'like', "%{$search}%");
                    })->orWhereHas('kendaraan', function ($q2) use ($search) {
                        $q2->where('nomor_polisi', 'like', "%{$search}%");
                    });
                });
            }

            $pajaks = $query->latest()->paginate(10)->withQueryString();
        }

        return view('admin.pembayaran-donasi', compact('pajaks', 'donasis', 'tab', 'tabCounts'));
    }

    public function proses(Request $request, PajakKendaraan $pajakKendaraan): RedirectResponse
    {
        $validated = $request->validate([
            'keterangan' => 'nullable|string|max:500',
        ]);

        $pajakKendaraan->update([
            'status'       => 'lunas',
            'keterangan'   => $validated['keterangan'] ?? null,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        NotifikasiHelper::kirim(
            $pajakKendaraan->wajib_pajak_id,
            'pembayaran',
            'Pajak Lunas',
            "Pembayaran pajak kendaraan {$pajakKendaraan->kendaraan->nomor_polisi} telah selesai diproses dan berstatus LUNAS."
        );

        return redirect()->route('admin.pembayaran-donasi', ['tab' => 'lunas'])
            ->with('success', 'Pembayaran pajak berhasil diproses.');
    }

    public function konfirmasi(Request $request, Donasi $donasi): RedirectResponse
    {
        $validated = $request->validate([
            'keterangan' => 'nullable|string|max:500',
        ]);

        $donasi->update([
            'status'       => 'dikonfirmasi',
            'confirmed_by' => Auth::id(),
            'confirmed_at' => now(),
        ]);

        $donasi->pajakKendaraan->update([
            'status'       => 'lunas',
            'keterangan'   => $validated['keterangan'] ?? null,
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        NotifikasiHelper::kirim(
            $donasi->csr_user_id,
            'donasi',
            'Donasi Dikonfirmasi',
            "Donasi untuk Wajib Pajak {$donasi->wajibPajak->nama_lengkap} telah dikonfirmasi dan pajak telah diproses."
        );

        NotifikasiHelper::kirim(
            $donasi->wajib_pajak_id,
            'pembayaran',
            'Pajak Lunas',
            "Donasi untuk pembayaran pajak kendaraan Anda telah dikonfirmasi dan berstatus LUNAS."
        );

        return redirect()->route('admin.pembayaran-donasi', ['tab' => 'lunas'])
            ->with('success', 'Donasi dikonfirmasi dan pajak berhasil diproses sebagai lunas.');
    }

    public function tolak(Donasi $donasi): RedirectResponse
    {
        $donasi->update([
            'status'       => 'ditolak',
            'confirmed_by' => Auth::id(),
            'confirmed_at' => now(),
        ]);

        NotifikasiHelper::kirim(
            $donasi->csr_user_id,
            'donasi',
            'Donasi Ditolak',
            "Donasi untuk Wajib Pajak {$donasi->wajibPajak->nama_lengkap} telah ditolak."
        );

        return redirect()->route('admin.pembayaran-donasi', ['tab' => 'verifikasi_donasi'])
            ->with('success', 'Donasi berhasil ditolak.');
    }
}
