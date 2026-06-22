<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\GaleriDonasiController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $galeris = \App\Models\GaleriDonasi::aktif()->terurut()->get();

    $lokasiJemput = \App\Models\JemputAntar::whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->whereIn('status', ['pending', 'dijadwalkan', 'dalam_perjalanan'])
        ->get(['id', 'latitude', 'longitude', 'tipe', 'status', 'alamat']);

    return view('welcome', compact('galeris', 'lokasiJemput'));
});

Route::get('/home', function () {
    return redirect()->route('dashboard');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->roles()->first()?->name;

        if (! $role) {
            return view('dashboard');
        }

        return match ($role) {
            'super-admin', 'admin' => redirect()->route('admin.dashboard'),
            'csr' => redirect()->route('csr.dashboard'),
            'wajib-pajak' => redirect()->route('wp.dashboard'),
            default => view('dashboard'),
        };
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes (super-admin, admin)
Route::middleware(['auth', 'verified', 'role:super-admin,admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pajak/{pajakKendaraan}', [\App\Http\Controllers\Admin\PajakController::class, 'show'])->name('pajak.show');
    Route::put('/pajak/{pajakKendaraan}/nominal', [\App\Http\Controllers\Admin\PajakController::class, 'updateNominal'])->name('pajak.update-nominal');
    Route::get('/pembayaran-donasi', [\App\Http\Controllers\Admin\PembayaranDonasiController::class, 'index'])->name('pembayaran-donasi');
    Route::post('/pembayaran-donasi/{pajakKendaraan}/proses', [\App\Http\Controllers\Admin\PembayaranDonasiController::class, 'proses'])->name('pembayaran-donasi.proses');
    Route::post('/pembayaran-donasi/{donasi}/konfirmasi', [\App\Http\Controllers\Admin\PembayaranDonasiController::class, 'konfirmasi'])->name('pembayaran-donasi.konfirmasi');
    Route::post('/pembayaran-donasi/{donasi}/tolak', [\App\Http\Controllers\Admin\PembayaranDonasiController::class, 'tolak'])->name('pembayaran-donasi.tolak');
});

Route::middleware(['auth', 'verified', 'role:super-admin,admin'])->group(function () {
    Route::resource('perusahaan', PerusahaanController::class);
    Route::resource('galeri-donasi', GaleriDonasiController::class);
    Route::resource('user', UserController::class);
    Route::resource('unit', UnitController::class);
    Route::resource('jabatan', JabatanController::class);
    Route::resource('pegawai', PegawaiController::class);
    Route::resource('role', RoleController::class);
    Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
    Route::post('/backup', [BackupController::class, 'store'])->name('backup.store');
});

// BPKA routes (diakses oleh admin/bpka — role sudah di-merge ke 'admin')
Route::middleware(['auth', 'verified', 'role:super-admin,admin'])->prefix('bpka')->name('bpka.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Bpka\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/verifikasi', [\App\Http\Controllers\Bpka\VerifikasiController::class, 'index'])->name('verifikasi');
    Route::get('/verifikasi/{wajibPajak}', [\App\Http\Controllers\Bpka\VerifikasiController::class, 'show'])->name('verifikasi.show');
    Route::post('/verifikasi/{wajibPajak}', [\App\Http\Controllers\Bpka\VerifikasiController::class, 'verifikasi'])->name('verifikasi.update');
    Route::get('/jemput-antar', [\App\Http\Controllers\Bpka\JemputAntarController::class, 'index'])->name('jemput-antar');
    Route::put('/jemput-antar/{jemputAntar}', [\App\Http\Controllers\Bpka\JemputAntarController::class, 'update'])->name('jemput-antar.update');
    Route::get('/laporan', [\App\Http\Controllers\Bpka\LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/export', [\App\Http\Controllers\Bpka\LaporanController::class, 'export'])->name('laporan.export');
});

// CSR routes
Route::middleware(['auth', 'verified', 'role:csr'])->prefix('csr')->name('csr.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Csr\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/donasi/create', [\App\Http\Controllers\Csr\DonasiController::class, 'create'])->name('donasi-create');
    Route::post('/donasi', [\App\Http\Controllers\Csr\DonasiController::class, 'store'])->name('donasi.store');
    Route::get('/donasi-saya', [\App\Http\Controllers\Csr\DonasiController::class, 'index'])->name('donasi-saya');
    Route::get('/donasi/{donasi}', [\App\Http\Controllers\Csr\DonasiController::class, 'show'])->name('donasi.show');
    Route::get('/laporan', [\App\Http\Controllers\Csr\LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/export', [\App\Http\Controllers\Csr\LaporanController::class, 'export'])->name('laporan.export');
});

// Wajib Pajak routes
Route::middleware(['auth', 'verified', 'role:wajib-pajak'])->prefix('wp')->name('wp.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Wp\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pendaftaran', [\App\Http\Controllers\Wp\PendaftaranController::class, 'create'])->name('pendaftaran');
    Route::post('/pendaftaran', [\App\Http\Controllers\Wp\PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/profil/edit', [\App\Http\Controllers\Wp\ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [\App\Http\Controllers\Wp\ProfilController::class, 'update'])->name('profil.update');
    Route::get('/ajukan-pajak', [\App\Http\Controllers\Wp\AjukanPajakController::class, 'create'])->name('ajukan-pajak');
    Route::post('/ajukan-pajak', [\App\Http\Controllers\Wp\AjukanPajakController::class, 'store'])->name('ajukan-pajak.store');
    Route::get('/pajak-saya', [\App\Http\Controllers\Wp\PajakController::class, 'index'])->name('pajak-saya');
    Route::get('/pajak/{pajakKendaraan}/edit', [\App\Http\Controllers\Wp\PajakController::class, 'edit'])->name('pajak.edit');
    Route::put('/pajak/{pajakKendaraan}', [\App\Http\Controllers\Wp\PajakController::class, 'update'])->name('pajak.update');
    Route::post('/pajak/{pajakKendaraan}/upload-bukti', [\App\Http\Controllers\Wp\PajakController::class, 'uploadBuktiBayar'])->name('pajak.upload-bukti');
    Route::get('/jemput-antar', [\App\Http\Controllers\Wp\JemputAntarController::class, 'index'])->name('jemput-antar');
    Route::get('/jemput-antar/create', [\App\Http\Controllers\Wp\JemputAntarController::class, 'create'])->name('jemput-antar.create');
    Route::post('/jemput-antar', [\App\Http\Controllers\Wp\JemputAntarController::class, 'store'])->name('jemput-antar.store');
});

// Shared authenticated routes (semua role)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/{notifikasi}/read', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');
    Route::post('/notifikasi/read-all', [NotifikasiController::class, 'markAllAsRead'])->name('notifikasi.read-all');
    Route::get('/files/{type}/{id}', [FileController::class, 'download'])->name('files.download');
});

// Admin-only shared routes
Route::middleware(['auth', 'verified', 'role:super-admin,admin'])->group(function () {
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');
    Route::get('/activity-log/{activityLog}', [ActivityLogController::class, 'show'])->name('activity-log.show');
    Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
    Route::post('/trash/restore', [TrashController::class, 'restore'])->name('trash.restore');
    Route::delete('/trash/force-delete', [TrashController::class, 'forceDelete'])->name('trash.force-delete');
});

require __DIR__.'/auth.php';
