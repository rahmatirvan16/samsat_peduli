<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PajakKendaraan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PajakController extends Controller
{
    public function show(PajakKendaraan $pajakKendaraan): View
    {
        $pajakKendaraan->load(['wajibPajak', 'kendaraan', 'donasis.csrUser', 'donasis.perusahaan']);

        return view('admin.pajak-detail', compact('pajakKendaraan'));
    }

    public function updateNominal(Request $request, PajakKendaraan $pajakKendaraan): RedirectResponse
    {
        $validated = $request->validate([
            'pkb_pokok'               => 'required|numeric|min:0',
            'pkb_sanksi'              => 'required|numeric|min:0',
            'opsen_pkb_pokok'         => 'required|numeric|min:0',
            'opsen_pkb_sanksi'        => 'required|numeric|min:0',
            'swdkllj_pokok'           => 'required|numeric|min:0',
            'swdkllj_sanksi'          => 'required|numeric|min:0',
            'masa_berlaku_pembayaran' => 'required|date|after:today',
        ]);

        $nominalPokok  = $validated['pkb_pokok'] + $validated['opsen_pkb_pokok'] + $validated['swdkllj_pokok'];
        $nominalSanksi = $validated['pkb_sanksi'] + $validated['opsen_pkb_sanksi'] + $validated['swdkllj_sanksi'];
        $nominalTotal  = $nominalPokok + $nominalSanksi;

        // Jika re-input setelah kadaluarsa: simpan nilai lama ke riwayat
        if ($pajakKendaraan->isExpired() && $pajakKendaraan->nominal_total > 0) {
            $riwayat   = $pajakKendaraan->riwayat_nominal ?? [];
            $riwayat[] = [
                'tanggal_input'           => $pajakKendaraan->updated_at?->toDateString(),
                'masa_berlaku_pembayaran' => $pajakKendaraan->masa_berlaku_pembayaran?->toDateString(),
                'nominal_pokok'           => (float) $pajakKendaraan->nominal_pokok,
                'nominal_sanksi'          => (float) $pajakKendaraan->nominal_sanksi,
                'nominal_total'           => (float) $pajakKendaraan->nominal_total,
                'keterangan'              => 'Kadaluarsa — diinput ulang oleh admin',
            ];
            $pajakKendaraan->riwayat_nominal = $riwayat;
        }

        $pajakKendaraan->update(array_merge($validated, [
            'nominal_pokok'  => $nominalPokok,
            'nominal_sanksi' => $nominalSanksi,
            'nominal_total'  => $nominalTotal,
        ]));

        return redirect()->route('admin.pajak.show', $pajakKendaraan)
            ->with('success', 'Data pajak berhasil diperbarui.');
    }
}
