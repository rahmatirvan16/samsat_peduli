<?php

/*
|==========================================================================
| TEST: Alur Konfirmasi & Penolakan Donasi
|==========================================================================
|
| File ini menguji fitur admin memproses donasi CSR menjadi lunas
| atau menolaknya kembali ke CSR.
|
| KONSEP BARU YANG DIPELAJARI:
|
| 1. assertDatabaseHas vs assertDatabaseMissing
|    - assertDatabaseHas    : pastikan data ADA di DB
|    - assertDatabaseMissing: pastikan data TIDAK ADA di DB
|
| 2. fresh() / refresh()
|    Setelah melakukan aksi yang mengubah DB, model yang sudah
|    di-load ke memori tidak otomatis terupdate.
|    Gunakan $model->fresh() untuk mengambil data terbaru dari DB.
|    Contoh: $pajak->fresh()->status === 'lunas'
|
| 3. post() untuk route POST
|    Route konfirmasi/tolak menggunakan method POST (bukan PUT/GET).
|
| 4. Menguji efek samping (side effects)
|    Satu aksi bisa mengubah beberapa tabel sekaligus.
|    Test yang baik memverifikasi SEMUA perubahan, bukan hanya satu.
*/

use App\Models\PajakKendaraan;
use App\Models\User;

// ─────────────────────────────────────────────────────────────
// SETUP
// ─────────────────────────────────────────────────────────────
beforeEach(function () {
    // Admin yang akan memproses donasi
    $this->admin = buatUser('admin');

    // CSR yang mengajukan donasi
    $csr = buatUser('csr');

    // WP yang mendapat donasi
    $wp        = buatWajibPajak();
    $kendaraan = buatKendaraan($wp);

    // Pajak dalam status menunggu donasi
    $this->pajak = buatPajak($wp, $kendaraan, [
        'status'           => 'menunggu_donasi',
        'jenis_pembayaran' => 'csr_bayar',
        'nominal_total'    => 500_000,
    ]);

    // Donasi yang sudah diajukan CSR, menunggu konfirmasi admin
    $this->donasi = buatDonasi($this->pajak, $csr);
});

// ─────────────────────────────────────────────────────────────
// TEST 1: KONFIRMASI DONASI → STATUS DONASI BERUBAH
// ─────────────────────────────────────────────────────────────
it('mengubah status donasi menjadi dikonfirmasi setelah admin konfirmasi', function () {
    // Pastikan status awal masih pending
    expect($this->donasi->status)->toBe('pending');

    // Admin klik "Proses Lunas" di tab Verifikasi Donasi
    $this->actingAs($this->admin)
         ->post(route('admin.pembayaran-donasi.konfirmasi', $this->donasi));

    // Verifikasi: status donasi sekarang 'dikonfirmasi'
    $this->assertDatabaseHas('donasis', [
        'id'           => $this->donasi->id,
        'status'       => 'dikonfirmasi',
        'confirmed_by' => $this->admin->id,
    ]);
});

// ─────────────────────────────────────────────────────────────
// TEST 2: KONFIRMASI DONASI → STATUS PAJAK OTOMATIS LUNAS
// ─────────────────────────────────────────────────────────────
it('mengubah status pajak menjadi lunas setelah donasi dikonfirmasi', function () {
    // Status pajak awalnya menunggu_donasi
    expect($this->pajak->status)->toBe('menunggu_donasi');

    $this->actingAs($this->admin)
         ->post(route('admin.pembayaran-donasi.konfirmasi', $this->donasi));

    // Efek samping: pajak yang berkaitan juga harus jadi lunas
    // Ini membuktikan bahwa satu aksi konfirmasi mengupdate DUA tabel sekaligus
    $this->assertDatabaseHas('pajak_kendaraans', [
        'id'           => $this->pajak->id,
        'status'       => 'lunas',
        'processed_by' => $this->admin->id,
    ]);
});

// ─────────────────────────────────────────────────────────────
// TEST 3: KONFIRMASI DENGAN KETERANGAN TERSIMPAN
// ─────────────────────────────────────────────────────────────
it('menyimpan keterangan opsional ke record pajak', function () {
    $this->actingAs($this->admin)
         ->post(route('admin.pembayaran-donasi.konfirmasi', $this->donasi), [
             'keterangan' => 'Donasi CSR Q2 2026 sudah diverifikasi.',
         ]);

    $this->assertDatabaseHas('pajak_kendaraans', [
        'id'         => $this->pajak->id,
        'status'     => 'lunas',
        'keterangan' => 'Donasi CSR Q2 2026 sudah diverifikasi.',
    ]);
});

// ─────────────────────────────────────────────────────────────
// TEST 4: KONFIRMASI REDIRECT KE TAB LUNAS
// ─────────────────────────────────────────────────────────────
it('mengarahkan ke tab lunas setelah konfirmasi berhasil', function () {
    $this->actingAs($this->admin)
         ->post(route('admin.pembayaran-donasi.konfirmasi', $this->donasi))
         ->assertRedirect(route('admin.pembayaran-donasi', ['tab' => 'lunas']));
});

// ─────────────────────────────────────────────────────────────
// TEST 5: TOLAK DONASI → STATUS BERUBAH MENJADI DITOLAK
// ─────────────────────────────────────────────────────────────
it('mengubah status donasi menjadi ditolak', function () {
    $this->actingAs($this->admin)
         ->post(route('admin.pembayaran-donasi.tolak', $this->donasi));

    $this->assertDatabaseHas('donasis', [
        'id'     => $this->donasi->id,
        'status' => 'ditolak',
    ]);
});

// ─────────────────────────────────────────────────────────────
// TEST 6: TOLAK DONASI → STATUS PAJAK TIDAK BERUBAH
// ─────────────────────────────────────────────────────────────
it('tidak mengubah status pajak ketika donasi ditolak', function () {
    $this->actingAs($this->admin)
         ->post(route('admin.pembayaran-donasi.tolak', $this->donasi));

    // Pajak harus tetap menunggu_donasi (bukan lunas)
    $this->assertDatabaseHas('pajak_kendaraans', [
        'id'     => $this->pajak->id,
        'status' => 'menunggu_donasi',
    ]);
});

// ─────────────────────────────────────────────────────────────
// TEST 7: TOLAK DONASI → REDIRECT KE TAB VERIFIKASI
// ─────────────────────────────────────────────────────────────
it('mengarahkan ke tab verifikasi setelah donasi ditolak', function () {
    $this->actingAs($this->admin)
         ->post(route('admin.pembayaran-donasi.tolak', $this->donasi))
         ->assertRedirect(route('admin.pembayaran-donasi', ['tab' => 'verifikasi_donasi']));
});

// ─────────────────────────────────────────────────────────────
// TEST 8: TAMU TIDAK BISA KONFIRMASI
// ─────────────────────────────────────────────────────────────
it('memblokir tamu yang mencoba konfirmasi donasi', function () {
    $this->post(route('admin.pembayaran-donasi.konfirmasi', $this->donasi))
         ->assertRedirect(route('login'));
});
