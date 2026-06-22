<?php

namespace App\Http\Controllers\Csr;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\PajakKendaraan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $perusahaanId = $user->perusahaan_id;

        $wpButuhDonasi = PajakKendaraan::where('status', 'menunggu_donasi')
            ->with(['wajibPajak', 'kendaraan'])
            ->count();

        $totalDonasi = Donasi::where('perusahaan_id', $perusahaanId)->count();
        $donasiPending = Donasi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'pending')
            ->count();
        $donasiKonfirmasi = Donasi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'dikonfirmasi')
            ->count();

        $totalNominalDonasi = Donasi::where('perusahaan_id', $perusahaanId)
            ->where('status', 'dikonfirmasi')
            ->sum('nominal_donasi');

        $recentDonasis = Donasi::where('perusahaan_id', $perusahaanId)
            ->with(['pajakKendaraan.kendaraan', 'wajibPajak'])
            ->latest()
            ->take(5)
            ->get();

        return view('csr.dashboard', compact(
            'wpButuhDonasi',
            'totalDonasi',
            'donasiPending',
            'donasiKonfirmasi',
            'totalNominalDonasi',
            'recentDonasis',
        ));
    }
}
