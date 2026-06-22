<?php

namespace App\Http\Controllers\Wp;

use App\Http\Controllers\Controller;
use App\Helpers\NotifikasiHelper;
use App\Models\WajibPajak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(): View
    {
        $user = auth()->user();
        $wajibPajak = $user->wajibPajak;

        if (!$wajibPajak) {
            return redirect()->route('wp.pendaftaran')
                ->with('error', 'Silakan lengkapi pendaftaran terlebih dahulu.');
        }

        return view('wp.profil-edit', compact('wajibPajak'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $wajibPajak = $user->wajibPajak;

        if (!$wajibPajak) {
            return redirect()->route('wp.pendaftaran')
                ->with('error', 'Silakan lengkapi pendaftaran terlebih dahulu.');
        }

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_disabilitas' => 'required|in:fisik,netra,rungu,wicara,mental,berbagai',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'foto_ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        DB::transaction(function () use ($validated, $request, $wajibPajak) {
            $updateData = [
                'nama_lengkap' => $validated['nama_lengkap'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'jenis_disabilitas' => $validated['jenis_disabilitas'],
                'alamat' => $validated['alamat'],
                'telepon' => $validated['telepon'],
                'status_verifikasi' => 'pengajuan_ulang',
                'catatan_verifikasi' => 'Permintaan perubahan data profil — menunggu verifikasi ulang oleh BPKA.',
            ];

            if ($request->hasFile('foto_ktp')) {
                $allowedMimeTypes = ['image/jpeg', 'image/png', 'application/pdf'];
                $file = $request->file('foto_ktp');
                if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'foto_ktp' => 'Tipe file tidak diizinkan. Hanya JPG, PNG, dan PDF yang diperbolehkan.',
                    ]);
                }
                $updateData['foto_ktp_path'] = $file->store('uploads', 'local');
            }

            $wajibPajak->update($updateData);
        });

        NotifikasiHelper::kirimKeBpka(
            'perubahan_profil',
            'Perubahan Data WP',
            'Wajib Pajak ' . $wajibPajak->nama_lengkap . ' (NIK: ' . $wajibPajak->nik . ') telah mengubah data profil dan memerlukan verifikasi ulang.'
        );

        return redirect()->route('wp.dashboard')
            ->with('success', 'Data profil berhasil diperbarui. Status Anda kini menjadi "Pengajuan Verifikasi Kembali". Menunggu verifikasi dari BPKA.');
    }
}
