<?php

namespace App\Http\Controllers\Csr;

use App\Http\Controllers\Controller;
use App\Helpers\NotifikasiHelper;
use App\Models\Donasi;
use App\Models\PajakKendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DonasiController extends Controller
{
    public function create(Request $request): View
    {
        $pajaks = PajakKendaraan::where('status', 'menunggu_donasi')
            ->with(['wajibPajak', 'kendaraan'])
            ->latest()
            ->get();

        $selectedPajak = null;
        if ($request->filled('pajak_id')) {
            $selectedPajak = PajakKendaraan::where('status', 'menunggu_donasi')
                ->where('id', $request->pajak_id)
                ->with(['wajibPajak', 'kendaraan'])
                ->first();
        }

        return view('csr.donasi-create', compact('pajaks', 'selectedPajak'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'pajak_kendaraan_id' => 'required|exists:pajak_kendaraans,id',
            'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Second check: verify MIME type
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        $file = $request->file('bukti_transfer');
        if ($file && !in_array($file->getMimeType(), $allowedMimeTypes)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['bukti_transfer' => 'Tipe file tidak diizinkan. Hanya JPG, PNG, dan PDF yang diperbolehkan.']);
        }

        $pajak = PajakKendaraan::where('status', 'menunggu_donasi')
            ->where('id', $validated['pajak_kendaraan_id'])
            ->firstOrFail();

        // Race condition guard: check no existing pending donasi for this pajak
        $existingPending = Donasi::where('pajak_kendaraan_id', $pajak->id)
            ->where('status', 'pending')
            ->exists();

        if ($existingPending) {
            return redirect()->route('csr.donasi-create')
                ->with('error', 'Pajak ini sudah memiliki donasi pending. Silakan pilih pajak lain.');
        }

        $buktiTransferPath = $file->store('uploads', 'local');
        $nominalPajak = (float) $pajak->nominal_total;
        $nominalDonasi = round($nominalPajak * 0.5, 2);

        DB::transaction(function () use ($pajak, $user, $nominalPajak, $nominalDonasi, $buktiTransferPath) {
            Donasi::create([
                'pajak_kendaraan_id' => $pajak->id,
                'wajib_pajak_id' => $pajak->wajib_pajak_id,
                'csr_user_id' => $user->id,
                'perusahaan_id' => $user->perusahaan_id,
                'nominal_pajak' => $nominalPajak,
                'nominal_donasi' => $nominalDonasi,
                'persentase' => 50.00,
                'bukti_transfer_path' => $buktiTransferPath,
                'status' => 'pending',
            ]);
        });

        NotifikasiHelper::kirimKeBpka(
            'donasi_baru',
            'Donasi Baru Masuk',
            'Perusahaan ' . $user->perusahaan->nama_perusahaan . ' mengirim donasi sebesar Rp ' . number_format($nominalDonasi, 0, ',', '.') . ' untuk WP ' . $pajak->wajibPajak->nama_lengkap . '.'
        );

        return redirect()->route('csr.donasi-saya')
            ->with('success', 'Donasi berhasil dikirim. Menunggu konfirmasi BPKA.');
    }

    public function index(Request $request): View
    {
        $user = auth()->user();

        $query = Donasi::where('csr_user_id', $user->id)
            ->with(['pajakKendaraan.kendaraan', 'wajibPajak']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $donasis = $query->latest()->paginate(10)->withQueryString();

        return view('csr.donasi-saya', compact('donasis'));
    }

    public function show(Request $request, int $id): View
    {
        $user = auth()->user();

        // Data isolation: only own donasi
        $donasi = Donasi::where('csr_user_id', $user->id)
            ->where('id', $id)
            ->with(['pajakKendaraan.kendaraan', 'wajibPajak', 'confirmedBy'])
            ->firstOrFail();

        return view('csr.donasi-show', compact('donasi'));
    }
}
