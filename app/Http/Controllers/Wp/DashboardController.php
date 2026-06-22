<?php

namespace App\Http\Controllers\Wp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $wajibPajak = $user->wajibPajak;

        if (!$wajibPajak) {
            return view('wp.dashboard', [
                'wajibPajak' => null,
                'statusVerifikasi' => null,
                'jumlahPajak' => 0,
                'jumlahJemputAntar' => 0,
                'pajaks' => collect(),
                'jemputAntars' => collect(),
            ]);
        }

        $statusVerifikasi = $wajibPajak->status_verifikasi;
        $jumlahPajak = $wajibPajak->pajakKendaraans()->count();
        $jumlahJemputAntar = $wajibPajak->jemputAntars()->count();

        $pajaks = $wajibPajak->pajakKendaraans()
            ->with(['kendaraan'])
            ->latest()
            ->get();

        $jemputAntars = $wajibPajak->jemputAntars()
            ->with(['pajakKendaraan.kendaraan'])
            ->latest()
            ->get();

        return view('wp.dashboard', compact(
            'wajibPajak',
            'statusVerifikasi',
            'jumlahPajak',
            'jumlahJemputAntar',
            'pajaks',
            'jemputAntars',
        ));
    }
}
