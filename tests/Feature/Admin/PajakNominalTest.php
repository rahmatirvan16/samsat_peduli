<?php

/*
|==========================================================================
| TEST: Kalkulasi & Update Nominal Pajak
|==========================================================================
|
| File ini menguji fitur admin mengisi nominal pajak di halaman detail.
|
| KONSEP DASAR TESTING YANG DIPELAJARI DI SINI:
|
| 1. ARRANGE → ACT → ASSERT (pola AAA)
|    - Arrange  : siapkan data yang dibutuhkan
|    - Act      : lakukan aksinya (kirim request HTTP)
|    - Assert   : periksa apakah hasilnya sesuai harapan
|
| 2. actingAs($user)
|    Mensimulasikan user yang sudah login.
|    Tanpa ini, semua request dianggap tamu (guest).
|
| 3. put(route(...), $data)
|    Mengirim HTTP PUT request ke route yang ditentukan,
|    sama seperti ketika admin klik tombol "Simpan Nominal" di browser.
|
| 4. assertRedirect()
|    Memastikan server membalas dengan redirect (302),
|    yang berarti proses berhasil dan user diarahkan ke halaman lain.
|
| 5. assertDatabaseHas('nama_tabel', [...])
|    Memastikan ada baris di database yang cocok dengan kondisi itu.
|    Ini adalah assertion terpenting: membuktikan data benar-benar tersimpan.
|
| 6. assertSessionHasErrors('nama_field')
|    Memastikan ada error validasi untuk field tersebut.
|    Berguna untuk test "skenario gagal".
*/

use App\Models\User;

// ─────────────────────────────────────────────────────────────
// SETUP: dijalankan SEBELUM setiap test dalam file ini
// ─────────────────────────────────────────────────────────────
beforeEach(function () {

    // Buat aktor: admin yang akan melakukan aksi
    $this->admin = buatUser('admin');

    // Buat data pajak yang akan diisi nominalnya
    $wp             = buatWajibPajak();
    $kendaraan      = buatKendaraan($wp);
    $this->pajak    = buatPajak($wp, $kendaraan);
});

// ─────────────────────────────────────────────────────────────
// TEST 1: KALKULASI NOMINAL BENAR
// ─────────────────────────────────────────────────────────────
it('menyimpan dan menghitung nominal dengan benar', function () {
    // ARRANGE: data yang akan dikirim (sama seperti input form admin)
    $payload = [
        'pkb_pokok'         => 300_000,
        'pkb_sanksi'        => 30_000,
        'opsen_pkb_pokok'   => 180_000,
        'opsen_pkb_sanksi'  => 18_000,
        'swdkllj_pokok'     => 35_000,
        'swdkllj_sanksi'    => 0,
    ];

    // ACT: admin submit form update nominal
    $this->actingAs($this->admin)
         ->put(route('admin.pajak.update-nominal', $this->pajak), $payload)
         ->assertRedirect(route('admin.pajak.show', $this->pajak));

    // ASSERT: periksa apakah database menyimpan nilai yang benar
    //
    // Kalkulasi yang diharapkan:
    //   nominal_pokok  = 300.000 + 180.000 + 35.000 = 515.000
    //   nominal_sanksi = 30.000  + 18.000  + 0       = 48.000
    //   nominal_total  = 515.000 + 48.000            = 563.000
    $this->assertDatabaseHas('pajak_kendaraans', [
        'id'               => $this->pajak->id,
        'pkb_pokok'        => 300_000,
        'pkb_sanksi'       => 30_000,
        'opsen_pkb_pokok'  => 180_000,
        'opsen_pkb_sanksi' => 18_000,
        'swdkllj_pokok'    => 35_000,
        'swdkllj_sanksi'   => 0,
        'nominal_pokok'    => 515_000,
        'nominal_sanksi'   => 48_000,
        'nominal_total'    => 563_000,
    ]);
});

// ─────────────────────────────────────────────────────────────
// TEST 2: SANKSI NOL — TOTAL = POKOK
// ─────────────────────────────────────────────────────────────
it('menghitung total dengan benar ketika semua sanksi nol', function () {
    $payload = [
        'pkb_pokok'         => 500_000,
        'pkb_sanksi'        => 0,
        'opsen_pkb_pokok'   => 300_000,
        'opsen_pkb_sanksi'  => 0,
        'swdkllj_pokok'     => 50_000,
        'swdkllj_sanksi'    => 0,
    ];

    $this->actingAs($this->admin)
         ->put(route('admin.pajak.update-nominal', $this->pajak), $payload);

    $this->assertDatabaseHas('pajak_kendaraans', [
        'id'             => $this->pajak->id,
        'nominal_pokok'  => 850_000, // 500.000 + 300.000 + 50.000
        'nominal_sanksi' => 0,
        'nominal_total'  => 850_000, // sama dengan pokok karena sanksi = 0
    ]);
});

// ─────────────────────────────────────────────────────────────
// TEST 3: VALIDASI — NILAI NEGATIF DITOLAK
// ─────────────────────────────────────────────────────────────
it('menolak nilai negatif pada field nominal', function () {
    // pkb_pokok negatif → tidak boleh lolos validasi
    $this->actingAs($this->admin)
         ->put(route('admin.pajak.update-nominal', $this->pajak), [
             'pkb_pokok'        => -100,
             'pkb_sanksi'       => 0,
             'opsen_pkb_pokok'  => 0,
             'opsen_pkb_sanksi' => 0,
             'swdkllj_pokok'    => 0,
             'swdkllj_sanksi'   => 0,
         ])
         ->assertSessionHasErrors('pkb_pokok');
});

// ─────────────────────────────────────────────────────────────
// TEST 4: VALIDASI — FIELD WAJIB KOSONG
// ─────────────────────────────────────────────────────────────
it('menolak jika ada field wajib yang tidak diisi', function () {
    // Kirim payload kosong sama sekali
    $this->actingAs($this->admin)
         ->put(route('admin.pajak.update-nominal', $this->pajak), [])
         ->assertSessionHasErrors([
             'pkb_pokok',
             'pkb_sanksi',
             'opsen_pkb_pokok',
             'opsen_pkb_sanksi',
             'swdkllj_pokok',
             'swdkllj_sanksi',
         ]);
});

// ─────────────────────────────────────────────────────────────
// TEST 5: AUTENTIKASI — TAMU TIDAK BISA AKSES
// ─────────────────────────────────────────────────────────────
it('mengarahkan tamu ke halaman login', function () {
    // Tidak pakai actingAs() → dianggap sebagai tamu
    $this->put(route('admin.pajak.update-nominal', $this->pajak), [
        'pkb_pokok' => 100_000,
    ])->assertRedirect(route('login'));
});

// ─────────────────────────────────────────────────────────────
// TEST 6: OTORISASI — USER BUKAN ADMIN TIDAK BISA AKSES
// ─────────────────────────────────────────────────────────────
it('memblokir user dengan role wajib-pajak', function () {
    $bukan_admin = buatUser('wajib-pajak');

    $this->actingAs($bukan_admin)
         ->put(route('admin.pajak.update-nominal', $this->pajak), [
             'pkb_pokok'        => 100_000,
             'pkb_sanksi'       => 0,
             'opsen_pkb_pokok'  => 0,
             'opsen_pkb_sanksi' => 0,
             'swdkllj_pokok'    => 0,
             'swdkllj_sanksi'   => 0,
         ])
         ->assertForbidden(); // HTTP 403
});
