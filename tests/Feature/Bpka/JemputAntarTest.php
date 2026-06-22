<?php

/*
|==========================================================================
| TEST: Update Status Jemput / Antar
|==========================================================================
|
| File ini menguji fitur petugas BPKA/Admin memperbarui status
| permintaan jemput dan antar dokumen.
|
| KONSEP BARU YANG DIPELAJARI:
|
| 1. Enum validation (in:value1,value2,...)
|    Beberapa field hanya boleh berisi nilai-nilai tertentu (enum).
|    Test harus memverifikasi bahwa nilai di luar daftar DITOLAK.
|
| 2. assertSessionHasErrors vs assertValid
|    - assertSessionHasErrors('field') : ada error validasi untuk field itu
|    - (kebalikannya)  assertValid(['field']) : tidak ada error
|
| 3. Menguji semua nilai enum valid (happy path loop)
|    Daripada 5 test terpisah untuk 5 nilai enum, bisa gunakan
|    dataset() Pest untuk menjalankan satu test dengan banyak input.
|
| 4. assertRedirect (tanpa argumen)
|    Kadang kita hanya perlu tahu bahwa response-nya adalah redirect,
|    tanpa peduli ke mana — tanda bahwa aksi berhasil diproses.
*/

// ─────────────────────────────────────────────────────────────
// SETUP
// ─────────────────────────────────────────────────────────────
beforeEach(function () {
    // Admin/BPKA yang akan memperbarui status
    $this->admin = buatUser('admin');

    // Buat WajibPajak + JemputAntar
    $wp = buatWajibPajak();
    $this->ja = buatJemputAntar($wp, ['status' => 'pending']);
});

// ─────────────────────────────────────────────────────────────
// TEST 1: STATUS BERUBAH KE DIJADWALKAN
// ─────────────────────────────────────────────────────────────
it('berhasil mengubah status jemput antar', function () {
    $this->actingAs($this->admin)
         ->put(route('bpka.jemput-antar.update', $this->ja), [
             'status' => 'dijadwalkan',
         ])
         ->assertRedirect(route('bpka.jemput-antar'));

    $this->assertDatabaseHas('jemput_antars', [
        'id'     => $this->ja->id,
        'status' => 'dijadwalkan',
    ]);
});

// ─────────────────────────────────────────────────────────────
// TEST 2: SEMUA NILAI ENUM VALID DITERIMA (DATASET)
// ─────────────────────────────────────────────────────────────
//
// KONSEP DATASET:
// Pest memiliki fitur "dataset" untuk menjalankan satu test
// dengan banyak input berbeda secara otomatis.
// Di sini kita uji kelima nilai enum dalam satu blok test.
//
it('menerima semua nilai status yang valid', function (string $status) {
    $this->actingAs($this->admin)
         ->put(route('bpka.jemput-antar.update', $this->ja), [
             'status' => $status,
         ])
         ->assertRedirect();

    $this->assertDatabaseHas('jemput_antars', [
        'id'     => $this->ja->id,
        'status' => $status,
    ]);
})->with([
    'pending',
    'dijadwalkan',
    'dalam_perjalanan',
    'selesai',
    'dibatalkan',
]);

// ─────────────────────────────────────────────────────────────
// TEST 3: STATUS TIDAK VALID DITOLAK
// ─────────────────────────────────────────────────────────────
it('menolak nilai status yang tidak ada di enum', function () {
    $this->actingAs($this->admin)
         ->put(route('bpka.jemput-antar.update', $this->ja), [
             'status' => 'nilai_tidak_valid',
         ])
         ->assertSessionHasErrors('status');

    // Pastikan data di DB tidak berubah
    $this->assertDatabaseHas('jemput_antars', [
        'id'     => $this->ja->id,
        'status' => 'pending', // tetap status awal
    ]);
});

// ─────────────────────────────────────────────────────────────
// TEST 4: STATUS WAJIB DIISI
// ─────────────────────────────────────────────────────────────
it('menolak request tanpa field status', function () {
    $this->actingAs($this->admin)
         ->put(route('bpka.jemput-antar.update', $this->ja), [])
         ->assertSessionHasErrors('status');
});

// ─────────────────────────────────────────────────────────────
// TEST 5: CATATAN TERSIMPAN (OPSIONAL)
// ─────────────────────────────────────────────────────────────
it('menyimpan catatan opsional bersama update status', function () {
    $this->actingAs($this->admin)
         ->put(route('bpka.jemput-antar.update', $this->ja), [
             'status'  => 'selesai',
             'catatan' => 'Dokumen sudah diserahkan ke wajib pajak.',
         ]);

    $this->assertDatabaseHas('jemput_antars', [
        'id'      => $this->ja->id,
        'status'  => 'selesai',
        'catatan' => 'Dokumen sudah diserahkan ke wajib pajak.',
    ]);
});

// ─────────────────────────────────────────────────────────────
// TEST 6: TAMU TIDAK BISA UPDATE
// ─────────────────────────────────────────────────────────────
it('mengarahkan tamu ke halaman login', function () {
    $this->put(route('bpka.jemput-antar.update', $this->ja), [
        'status' => 'selesai',
    ])->assertRedirect(route('login'));
});

// ─────────────────────────────────────────────────────────────
// TEST 7: WAJIB PAJAK TIDAK BISA UPDATE
// ─────────────────────────────────────────────────────────────
it('memblokir user wajib pajak yang mencoba update status', function () {
    $wp_user = buatUser('wajib-pajak');

    $this->actingAs($wp_user)
         ->put(route('bpka.jemput-antar.update', $this->ja), [
             'status' => 'selesai',
         ])
         ->assertForbidden();
});
