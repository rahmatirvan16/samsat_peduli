<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\PajakKendaraan;
use App\Models\WajibPajak;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'wp_pending' => WajibPajak::whereIn('status_verifikasi', ['pending'])->count(),
            'wp_belum_sirehsos' => WajibPajak::where('status_verifikasi', 'belum_tersirehsos')->count(),
            'wp_terverifikasi' => WajibPajak::where('status_verifikasi', 'terdaftar_sirehsos')->count(),
            'wp_ditolak' => WajibPajak::where('status_verifikasi', 'ditolak')->count(),
            'donasi_pending' => Donasi::where('status', 'pending')->count(),
            'donasi_konfirmasi' => Donasi::where('status', 'dikonfirmasi')->count(),
            'pajak_menunggu' => PajakKendaraan::where('status', 'menunggu_donasi')->count(),
            'pajak_lunas' => PajakKendaraan::where('status', 'lunas')->count(),
            'total_donasi_nominal' => Donasi::where('status', 'dikonfirmasi')->sum('nominal_donasi'),
        ];

        $recentWp = WajibPajak::with('user')->latest()->take(5)->get();
        $recentDonasi = Donasi::with(['wajibPajak', 'csrUser', 'perusahaan'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentWp', 'recentDonasi'));
    }
}
