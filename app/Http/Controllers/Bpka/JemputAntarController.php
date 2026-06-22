<?php

namespace App\Http\Controllers\Bpka;

use App\Helpers\NotifikasiHelper;
use App\Http\Controllers\Controller;
use App\Models\JemputAntar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JemputAntarController extends Controller
{
    public function index(): View
    {
        $jemputAntars = JemputAntar::with(['wajibPajak', 'pajakKendaraan.kendaraan', 'petugas'])
            ->latest()
            ->paginate(10);

        return view('bpka.jemput-antar', compact('jemputAntars'));
    }

    public function update(Request $request, JemputAntar $jemputAntar): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,dijadwalkan,dalam_perjalanan,selesai,dibatalkan',
            'catatan' => 'nullable|string|max:500',
        ]);

        $jemputAntar->update($validated);

        // Notify WP
        NotifikasiHelper::kirim(
            $jemputAntar->wajib_pajak_id,
            'jemput_antar',
            'Status Jemput/Antar Diperbarui',
            "Permintaan jemput/antar Anda telah diperbarui statusnya menjadi: {$validated['status']}."
        );

        return redirect()->route('bpka.jemput-antar')
            ->with('success', 'Data jemput/antar berhasil diperbarui.');
    }
}
