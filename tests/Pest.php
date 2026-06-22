<?php

use App\Models\Donasi;
use App\Models\JemputAntar;
use App\Models\Kendaraan;
use App\Models\PajakKendaraan;
use App\Models\Perusahaan;
use App\Models\Role;
use App\Models\User;
use App\Models\WajibPajak;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
| Semua test di folder Feature menggunakan TestCase Laravel dan
| RefreshDatabase (database dikosongkan & dimigrasikan ulang tiap test).
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Helper Functions
|--------------------------------------------------------------------------
| Fungsi-fungsi ini dipakai di semua file test untuk mengurangi
| duplikasi kode (DRY - Don't Repeat Yourself).
|
| KONSEP: Helper function seperti "resep" yang bisa dipanggil
| berkali-kali. Daripada nulis langkah yang sama di 10 test,
| kita simpan di sini dan panggil dengan satu baris.
*/

/**
 * Buat role jika belum ada, kembalikan objek Role.
 * "firstOrCreate" = ambil yang sudah ada, atau buat baru.
 *
 * Proyek ini menggunakan App\Models\Role (custom), bukan Spatie.
 */
function buatRole(string $nama): Role
{
    return Role::firstOrCreate(['name' => $nama, 'guard_name' => 'web']);
}

/**
 * Buat user dengan role tertentu.
 * Ini yang paling sering dipakai: membuat "aktor" untuk test.
 *
 * Role dilampirkan via pivot table user_has_roles menggunakan
 * $user->roles()->attach(), sesuai implementasi custom proyek ini.
 */
function buatUser(string $role): User
{
    $roleModel = buatRole($role);
    $user = User::factory()->create();
    $user->roles()->attach($roleModel->id);
    return $user;
}

/**
 * Buat WajibPajak dengan data minimal yang valid.
 * Menerima $overrides untuk mengganti nilai default tertentu.
 *
 * Contoh pakai:
 *   buatWajibPajak()                        → data default
 *   buatWajibPajak(['nik' => '9999...'])    → override NIK
 */
function buatWajibPajak(array $overrides = []): WajibPajak
{
    $roleModel = buatRole('wajib-pajak');
    $wpUser = User::factory()->create();
    $wpUser->roles()->attach($roleModel->id);

    return WajibPajak::create(array_merge([
        'user_id'           => $wpUser->id,
        'nik'               => fake()->unique()->numerify('################'),
        'nama_lengkap'      => 'Wajib Pajak Test',
        'tempat_lahir'      => 'Banda Aceh',
        'tanggal_lahir'     => '1990-05-15',
        'jenis_disabilitas' => 'fisik',
        'alamat'            => 'Jl. Test No. 1, Banda Aceh',
        'telepon'           => '08123456789',
        'status_verifikasi' => 'terdaftar_sirehsos',
    ], $overrides));
}

/**
 * Buat Kendaraan milik WajibPajak tertentu.
 */
function buatKendaraan(WajibPajak $wp, array $overrides = []): Kendaraan
{
    return Kendaraan::create(array_merge([
        'wajib_pajak_id'  => $wp->id,
        'nomor_polisi'    => 'BL ' . fake()->unique()->numerify('####') . ' AB',
        'jenis_kendaraan' => 'motor',
        'merek'           => 'Honda',
        'tipe'            => 'Beat',
        'tahun_pembuatan' => 2020,
        'cc'              => 110,
        'bahan_bakar'     => 'bensin',
    ], $overrides));
}

/**
 * Buat PajakKendaraan (pengajuan pajak).
 * Status default 'belum_bayar' — belum ada nominal yang diisi admin.
 */
function buatPajak(WajibPajak $wp, Kendaraan $kendaraan, array $overrides = []): PajakKendaraan
{
    return PajakKendaraan::create(array_merge([
        'wajib_pajak_id'   => $wp->id,
        'kendaraan_id'     => $kendaraan->id,
        'status'           => 'belum_bayar',
        'jenis_pembayaran' => 'sendiri_bayar',
    ], $overrides));
}

/**
 * Buat Donasi dengan status 'pending'.
 * Memerlukan PajakKendaraan dan User CSR yang sudah ada.
 */
function buatDonasi(PajakKendaraan $pajak, User $csr, array $overrides = []): Donasi
{
    $perusahaan = Perusahaan::first() ?? Perusahaan::create([
        'nama_perusahaan'  => 'PT. Test Sejahtera',
        'alamat'           => 'Jl. Perusahaan No. 1',
        'telepon'          => '0651-111111',
        'email'            => 'test@perusahaan.id',
        'penanggung_jawab' => 'Budi Penanggung',
        'status'           => 'aktif',
    ]);

    return Donasi::create(array_merge([
        'pajak_kendaraan_id' => $pajak->id,
        'wajib_pajak_id'     => $pajak->wajib_pajak_id,
        'csr_user_id'        => $csr->id,
        'perusahaan_id'      => $perusahaan->id,
        'nominal_pajak'      => 500000,
        'nominal_donasi'     => 500000,
        'persentase'         => 100.00,
        'status'             => 'pending',
    ], $overrides));
}

/**
 * Buat JemputAntar milik WajibPajak tertentu.
 */
function buatJemputAntar(WajibPajak $wp, array $overrides = []): JemputAntar
{
    // pajak_kendaraan_id wajib NOT NULL — buat otomatis jika tidak disediakan
    if (! isset($overrides['pajak_kendaraan_id'])) {
        $kendaraan = buatKendaraan($wp);
        $pajak     = buatPajak($wp, $kendaraan);
        $overrides['pajak_kendaraan_id'] = $pajak->id;
    }

    return JemputAntar::create(array_merge([
        'wajib_pajak_id'  => $wp->id,
        'tipe'            => 'jemput_notice_lama',
        'alamat'          => 'Jl. Test No. 1, Banda Aceh',
        'tanggal_request' => now()->toDateString(),
        'status'          => 'pending',
    ], $overrides));
}
