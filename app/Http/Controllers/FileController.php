<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\PajakKendaraan;
use App\Models\WajibPajak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    private const ALLOWED_TYPES = ['ktp', 'surat_disabilitas', 'bukti_transfer', 'notice', 'stnk', 'bukti_pembayaran'];

    public function download(Request $request, string $type, int $id)
    {
        if (!in_array($type, self::ALLOWED_TYPES)) {
            abort(400, 'Tipe file tidak valid.');
        }

        $user = $request->user();

        return match ($type) {
            'ktp' => $this->downloadKtp($user, $id),
            'surat_disabilitas' => $this->downloadSuratDisabilitas($user, $id),
            'bukti_transfer' => $this->downloadBuktiTransfer($user, $id),
            'bukti_pembayaran' => $this->downloadBuktiPembayaran($user, $id),
            'notice' => $this->downloadNotice($user, $id),
            'stnk' => $this->downloadStnk($user, $id),
        };
    }

    private function downloadKtp($user, int $id)
    {
        $wp = WajibPajak::findOrFail($id);

        if (!$this->canAccessWpFile($user, $wp)) {
            abort(403, 'Anda tidak memiliki akses ke file ini.');
        }

        if (!$wp->foto_ktp_path || !Storage::disk('local')->exists($wp->foto_ktp_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('local')->download($wp->foto_ktp_path, 'ktp_' . $wp->nik . '.jpg');
    }

    private function downloadSuratDisabilitas($user, int $id)
    {
        $wp = WajibPajak::findOrFail($id);

        if (!$this->canAccessWpFile($user, $wp)) {
            abort(403, 'Anda tidak memiliki akses ke file ini.');
        }

        if (!$wp->foto_surat_disabilitas_path || !Storage::disk('local')->exists($wp->foto_surat_disabilitas_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('local')->download($wp->foto_surat_disabilitas_path, 'surat_disabilitas_' . $wp->nik . '.jpg');
    }

    private function downloadBuktiTransfer($user, int $id)
    {
        $donasi = Donasi::findOrFail($id);

        $canAccess = $user->isAdmin()
            || $user->isBpka()
            || ($user->isCsr() && $donasi->csr_user_id === $user->id);

        if (!$canAccess) {
            abort(403, 'Anda tidak memiliki akses ke file ini.');
        }

        if (!$donasi->bukti_transfer_path || !Storage::disk('local')->exists($donasi->bukti_transfer_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('local')->download($donasi->bukti_transfer_path, 'bukti_transfer_donasi_' . $donasi->id . '.jpg');
    }

    private function downloadNotice($user, int $id)
    {
        $pajak = PajakKendaraan::findOrFail($id);

        $canAccess = $user->isAdmin()
            || $user->isBpka();

        if (!$canAccess && $user->isWajibPajak()) {
            $wp = $user->wajibPajak;
            if ($wp && $pajak->wajib_pajak_id === $wp->id) {
                $canAccess = true;
            }
        }

        if (!$canAccess) {
            abort(403, 'Anda tidak memiliki akses ke file ini.');
        }

        if (!$pajak->notice_path || !Storage::disk('local')->exists($pajak->notice_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('local')->response($pajak->notice_path, 'notice_pajak_' . $pajak->id . '.pdf', [
            'Content-Disposition' => 'inline',
        ]);
    }

    private function downloadStnk($user, int $id)
    {
        $kendaraan = \App\Models\Kendaraan::findOrFail($id);

        $canAccess = $user->isAdmin()
            || $user->isBpka();

        if (!$canAccess && $user->isWajibPajak()) {
            $wp = $user->wajibPajak;
            if ($wp && $kendaraan->wajib_pajak_id === $wp->id) {
                $canAccess = true;
            }
        }

        if (!$canAccess) {
            abort(403, 'Anda tidak memiliki akses ke file ini.');
        }

        if (!$kendaraan->foto_stnk_path || !Storage::disk('local')->exists($kendaraan->foto_stnk_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('local')->download($kendaraan->foto_stnk_path, 'stnk_' . $kendaraan->nomor_polisi . '.jpg');
    }

    private function downloadBuktiPembayaran($user, int $id)
    {
        $pajak = PajakKendaraan::findOrFail($id);

        $canAccess = $user->isAdmin()
            || $user->isBpka();

        if (!$canAccess && $user->isWajibPajak()) {
            $wp = $user->wajibPajak;
            if ($wp && $pajak->wajib_pajak_id === $wp->id) {
                $canAccess = true;
            }
        }

        if (!$canAccess) {
            abort(403, 'Anda tidak memiliki akses ke file ini.');
        }

        if (!$pajak->bukti_pembayaran_path || !Storage::disk('local')->exists($pajak->bukti_pembayaran_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Serve inline agar bisa dipreview di browser (bukan forced download)
        return Storage::disk('local')->response($pajak->bukti_pembayaran_path, 'bukti_pembayaran_' . $pajak->id . '.jpg', [
            'Content-Disposition' => 'inline',
        ]);
    }

    private function canAccessWpFile($user, WajibPajak $wp): bool
    {
        if ($user->isAdmin() || $user->isBpka()) {
            return true;
        }

        if ($user->isWajibPajak()) {
            $userWp = $user->wajibPajak;
            return $userWp && $userWp->id === $wp->id;
        }

        return false;
    }
}
