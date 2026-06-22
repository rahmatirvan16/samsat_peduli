<?php

namespace App\Http\Controllers\Bpka;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\PajakKendaraan;
use App\Models\WajibPajak;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date', now()->startOfYear()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $totalWp = WajibPajak::where('status_verifikasi', 'terdaftar_sirehsos')
            ->whereBetween('verified_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();

        $totalDonasi = Donasi::where('status', 'dikonfirmasi')
            ->whereBetween('confirmed_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('nominal_donasi');

        $totalPajakLunas = PajakKendaraan::where('status', 'lunas')
            ->whereBetween('processed_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();

        $totalNominalPajak = PajakKendaraan::where('status', 'lunas')
            ->whereBetween('processed_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('nominal_total');

        // Monthly breakdown
        $monthlyStats = PajakKendaraan::where('status', 'lunas')
            ->whereBetween('processed_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->selectRaw("DATE_FORMAT(processed_at, '%Y-%m') as bulan, COUNT(*) as total_pajak, SUM(nominal_total) as total_nominal")
            ->groupByRaw("DATE_FORMAT(processed_at, '%Y-%m')")
            ->orderBy('bulan')
            ->get();

        return view('bpka.laporan', compact(
            'startDate',
            'endDate',
            'totalWp',
            'totalDonasi',
            'totalPajakLunas',
            'totalNominalPajak',
            'monthlyStats'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $startDate = $request->input('start_date', now()->startOfYear()->format('Y-m-d'));
        $endDate   = $request->input('end_date', now()->format('Y-m-d'));

        $totalWp = WajibPajak::where('status_verifikasi', 'terdaftar_sirehsos')
            ->whereBetween('verified_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();

        $totalDonasi = Donasi::where('status', 'dikonfirmasi')
            ->whereBetween('confirmed_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('nominal_donasi');

        $totalPajakLunas = PajakKendaraan::where('status', 'lunas')
            ->whereBetween('processed_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();

        $totalNominalPajak = PajakKendaraan::where('status', 'lunas')
            ->whereBetween('processed_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('nominal_total');

        $monthlyStats = PajakKendaraan::where('status', 'lunas')
            ->whereBetween('processed_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->selectRaw("DATE_FORMAT(processed_at, '%Y-%m') as bulan, COUNT(*) as total_pajak, SUM(nominal_total) as total_nominal")
            ->groupByRaw("DATE_FORMAT(processed_at, '%Y-%m')")
            ->orderBy('bulan')
            ->get();

        $filename = 'laporan-' . $startDate . '-sd-' . $endDate . '.csv';

        return response()->streamDownload(function () use ($startDate, $endDate, $totalWp, $totalDonasi, $totalPajakLunas, $totalNominalPajak, $monthlyStats) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF"); // BOM agar Excel baca UTF-8 dengan benar

            fputcsv($f, ['LAPORAN SAMSAT PEDULI'], ';');
            fputcsv($f, ['Periode', $startDate . ' s/d ' . $endDate], ';');
            fputcsv($f, ['Diekspor pada', now()->format('d M Y H:i')], ';');
            fputcsv($f, [], ';');

            fputcsv($f, ['RINGKASAN'], ';');
            fputcsv($f, ['Total WP Terverifikasi', $totalWp], ';');
            fputcsv($f, ['Total Donasi Diterima', 'Rp ' . number_format($totalDonasi, 0, ',', '.')], ';');
            fputcsv($f, ['Total Pajak Lunas', $totalPajakLunas], ';');
            fputcsv($f, ['Total Nominal Pajak Lunas', 'Rp ' . number_format($totalNominalPajak, 0, ',', '.')], ';');
            fputcsv($f, [], ';');

            fputcsv($f, ['STATISTIK BULANAN'], ';');
            fputcsv($f, ['Bulan', 'Total Pajak Lunas', 'Total Nominal (Rp)'], ';');
            foreach ($monthlyStats as $stat) {
                fputcsv($f, [$stat->bulan, $stat->total_pajak, $stat->total_nominal], ';');
            }

            fclose($f);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
