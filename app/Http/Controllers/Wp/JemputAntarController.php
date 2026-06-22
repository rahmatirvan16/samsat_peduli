<?php

namespace App\Http\Controllers\Wp;

use App\Http\Controllers\Controller;
use App\Helpers\NotifikasiHelper;
use App\Models\JemputAntar;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JemputAntarController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $wajibPajak = $user->wajibPajak;

        if (!$wajibPajak) {
            return view('wp.jemput-antar', [
                'jemputAntars' => collect(),
                'pajaks' => collect(),
            ]);
        }

        $jemputAntars = $wajibPajak->jemputAntars()
            ->with(['pajakKendaraan.kendaraan', 'petugas'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $pajaks = $wajibPajak->pajakKendaraans()
            ->where('status', 'lunas')
            ->with('kendaraan')
            ->get();

        return view('wp.jemput-antar', compact('jemputAntars', 'pajaks'));
    }

    public function create(Request $request): View
    {
        return $this->index($request);
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $wajibPajak = $user->wajibPajak;

        if (!$wajibPajak) {
            return redirect()->route('wp.jemput-antar')
                ->with('error', 'Data Wajib Pajak tidak ditemukan.');
        }

        $validated = $request->validate([
            'pajak_kendaraan_id' => 'required|exists:pajak_kendaraans,id',
            'tipe' => 'required|in:jemput_notice_lama,antar_notice_baru',
            'alamat' => 'required|string',
            'tanggal_request' => 'required|date|after_or_equal:today',
        ]);

        // IDOR protection: ensure pajak belongs to this WP
        $pajak = $wajibPajak->pajakKendaraans()->where('id', $validated['pajak_kendaraan_id'])->first();
        if (!$pajak) {
            return redirect()->route('wp.jemput-antar')
                ->with('error', 'Data pajak tidak valid.');
        }

        // Pajak must be lunas
        if ($pajak->status !== 'lunas') {
            return redirect()->route('wp.jemput-antar')
                ->with('error', 'Pajak harus berstatus lunas untuk mengajukan jemput/antar.');
        }

        JemputAntar::create([
            'wajib_pajak_id' => $wajibPajak->id,
            'pajak_kendaraan_id' => $pajak->id,
            'tipe' => $validated['tipe'],
            'alamat' => $validated['alamat'],
            'tanggal_request' => $validated['tanggal_request'],
            'status' => 'pending',
        ]);

        NotifikasiHelper::kirimKeBpka(
            'jemput_antar_baru',
            'Permintaan Jemput/Antar Baru',
            'WP ' . $wajibPajak->nama_lengkap . ' mengajukan permintaan ' . str_replace('_', ' ', $validated['tipe']) . '.'
        );

        return redirect()->route('wp.jemput-antar')
            ->with('success', 'Permintaan jemput/antar berhasil dikirim.');
    }
}
