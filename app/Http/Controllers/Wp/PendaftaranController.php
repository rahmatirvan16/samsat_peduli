<?php

namespace App\Http\Controllers\Wp;

use App\Http\Controllers\Controller;
use App\Helpers\NotifikasiHelper;
use App\Models\WajibPajak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function create(): View
    {
        $user = auth()->user();

        if ($user->wajibPajak) {
            abort(redirect()->route('wp.dashboard'));
        }

        return view('wp.pendaftaran');
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->wajibPajak) {
            return redirect()->route('wp.dashboard')
                ->with('error', 'Anda sudah terdaftar sebagai Wajib Pajak.');
        }

        $validated = $request->validate([
            // Data Pribadi
            'nik' => 'required|string|size:16|unique:wajib_pajaks,nik',
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_disabilitas' => 'required|in:fisik,netra,rungu,wicara,mental,berbagai',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'foto_ktp' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $allowedMimeTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        $file = $request->file('foto_ktp');
        if ($file && !in_array($file->getMimeType(), $allowedMimeTypes)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['foto_ktp' => 'Tipe file tidak diizinkan. Hanya JPG, PNG, dan PDF yang diperbolehkan.']);
        }

        $fotoKtpPath = $request->file('foto_ktp')->store('uploads', 'local');

        DB::transaction(function () use ($validated, $user, $fotoKtpPath) {
            WajibPajak::create([
                'user_id' => $user->id,
                'nik' => $validated['nik'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'jenis_disabilitas' => $validated['jenis_disabilitas'],
                'alamat' => $validated['alamat'],
                'telepon' => $validated['telepon'],
                'foto_ktp_path' => $fotoKtpPath,
            ]);
        });

        NotifikasiHelper::kirimKeBpka(
            'pendaftaran_baru',
            'Pendaftaran WP Baru',
            'Wajib Pajak baru telah mendaftar: ' . $validated['nama_lengkap'] . ' (NIK: ' . $validated['nik'] . ')'
        );

        return redirect()->route('wp.ajukan-pajak')
            ->with('success', 'Pendaftaran berhasil! Silakan lengkapi data pajak kendaraan Anda.');
    }
}
