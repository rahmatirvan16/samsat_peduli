<?php

namespace App\Http\Controllers\Bpka;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\PajakKendaraan;
use App\Models\WajibPajak;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'wp_pending' => WajibPajak::whereIn('status_verifikasi', ['pending'])->count(),
            'wp_pengajuan_ulang' => WajibPajak::where('status_verifikasi', 'pengajuan_ulang')->count(),
            'wp_belum_sirehsos' => WajibPajak::where('status_verifikasi', 'belum_tersirehsos')->count(),
            'wp_terverifikasi' => WajibPajak::where('status_verifikasi', 'terdaftar_sirehsos')->count(),
            'donasi_pending' => Donasi::where('status', 'pending')->count(),
            'pajak_menunggu' => PajakKendaraan::where('status', 'menunggu_donasi')->count(),
            'pajak_lunas' => PajakKendaraan::where('status', 'lunas')->count(),
        ];

        return view('bpka.dashboard', compact('stats'));
    }
}
