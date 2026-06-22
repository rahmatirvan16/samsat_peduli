<?php

namespace App\Http\Controllers\Csr;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $perusahaanId = $user->perusahaan_id;

        $query = Donasi::where('perusahaan_id', $perusahaanId)
            ->with(['pajakKendaraan.kendaraan', 'wajibPajak', 'csrUser']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('dari_tanggal')) {
            $query->whereDate('created_at', '>=', $request->dari_tanggal);
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('created_at', '<=', $request->sampai_tanggal);
        }

        $donasis = $query->latest()->paginate(15)->withQueryString();

        // Summary stats
        $totalNominal = Donasi::where('perusahaan_id', $perusahaanId)
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->when($request->filled('dari_tanggal'), fn($q) => $q->whereDate('created_at', '>=', $request->dari_tanggal))
            ->when($request->filled('sampai_tanggal'), fn($q) => $q->whereDate('created_at', '<=', $request->sampai_tanggal))
            ->sum('nominal_donasi');

        return view('csr.laporan', compact('donasis', 'totalNominal'));
    }

    public function export(Request $request): StreamedResponse
    {
        $user = auth()->user();
        $perusahaanId = $user->perusahaan_id;

        $query = Donasi::where('perusahaan_id', $perusahaanId)
            ->with(['pajakKendaraan.kendaraan', 'wajibPajak', 'confirmedBy']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('dari_tanggal')) {
            $query->whereDate('created_at', '>=', $request->dari_tanggal);
        }
        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('created_at', '<=', $request->sampai_tanggal);
        }

        $donasis  = $query->latest()->get();
        $filename = 'laporan-donasi-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($donasis) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");

            fputcsv($f, ['No', 'Wajib Pajak', 'No. Polisi', 'Nominal Pajak (Rp)', 'Nominal Donasi (Rp)', 'Status', 'Dikonfirmasi Oleh', 'Tanggal', 'Catatan'], ';');

            foreach ($donasis as $i => $donasi) {
                $statusLabel = match ($donasi->status) {
                    'dikonfirmasi' => 'Dikonfirmasi',
                    'ditolak'      => 'Ditolak',
                    default        => 'Pending',
                };
                fputcsv($f, [
                    $i + 1,
                    $donasi->wajibPajak?->nama_lengkap ?? '-',
                    $donasi->pajakKendaraan?->kendaraan?->nomor_polisi ?? '-',
                    $donasi->nominal_pajak,
                    $donasi->nominal_donasi,
                    $statusLabel,
                    $donasi->confirmedBy?->name ?? '-',
                    $donasi->created_at->format('d M Y H:i'),
                    $donasi->catatan ?? '-',
                ], ';');
            }

            fclose($f);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
