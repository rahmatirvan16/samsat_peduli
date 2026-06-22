<?php

namespace Database\Seeders;

use App\Models\Donasi;
use App\Models\GaleriDonasi;
use App\Models\Jabatan;
use App\Models\JemputAntar;
use App\Models\Kendaraan;
use App\Models\Notifikasi;
use App\Models\PajakKendaraan;
use App\Models\Pegawai;
use App\Models\Permission;
use App\Models\Perusahaan;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use App\Models\WajibPajak;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->seedRoles();
        $this->seedPermissions();
        $this->seedRolePermissions();
        $this->seedUnits();
        $this->seedJabatans();
        $this->seedPerusahaans();
        $this->seedUsers();
        $this->seedPegawais();
        $this->seedWajibPajaks();
        $this->seedKendaraans();
        $this->seedPajakKendaraans();
        $this->seedDonasis();
        $this->seedJemputAntars();
        $this->seedNotifikasis();
        $this->seedGaleriDonasis();
    }

    private function seedRoles(): void
    {
        $roles = ['super-admin', 'admin', 'csr', 'wajib-pajak'];

        foreach ($roles as $role) {
            Role::create(['name' => $role, 'guard_name' => 'web']);
        }
    }

    private function seedPermissions(): void
    {
        $modules = ['wajib-pajak', 'kendaraan', 'pajak', 'donasi', 'pembayaran-donasi', 'jemput-antar', 'perusahaan', 'galeri-donasi', 'user', 'role', 'unit', 'jabatan', 'pegawai', 'notifikasi', 'laporan', 'backup', 'activity-log', 'trash'];
        $actions = ['create', 'read', 'update', 'delete', 'restore', 'force-delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(
                    ['name' => "{$module}-{$action}", 'guard_name' => 'web']
                );
            }
        }
    }

    private function seedRolePermissions(): void
    {
        $superAdmin = Role::where('name', 'super-admin')->first();
        $superAdmin->permissions()->sync(Permission::pluck('id'));

        $admin = Role::where('name', 'admin')->first();
        $admin->permissions()->sync(Permission::pluck('id'));

        $csr = Role::where('name', 'csr')->first();
        $csr->permissions()->sync(Permission::whereIn('name', [
            'wajib-pajak-read',
            'pajak-read',
            'donasi-create', 'donasi-read', 'donasi-update',
            'pembayaran-donasi-read',
            'jemput-antar-read',
            'notifikasi-read',
            'laporan-read',
        ])->pluck('id'));

        $wp = Role::where('name', 'wajib-pajak')->first();
        $wp->permissions()->sync(Permission::whereIn('name', [
            'wajib-pajak-read', 'wajib-pajak-update',
            'kendaraan-read',
            'pajak-read',
            'donasi-read',
            'jemput-antar-create', 'jemput-antar-read',
            'notifikasi-read',
        ])->pluck('id'));
    }

    private function seedUnits(): void
    {
        $units = [
            ['nama_unit' => 'Unit Pelayanan', 'kode_unit' => 'UP', 'deskripsi' => 'Unit pelayanan publik dan administrasi'],
            ['nama_unit' => 'Unit Verifikasi', 'kode_unit' => 'UV', 'deskripsi' => 'Unit verifikasi data wajib pajak disabilitas'],
            ['nama_unit' => 'Unit Keuangan', 'kode_unit' => 'UK', 'deskripsi' => 'Unit pengelolaan keuangan dan donasi CSR'],
            ['nama_unit' => 'Unit Lapangan', 'kode_unit' => 'UL', 'deskripsi' => 'Unit koordinasi lapangan dan jemput antar'],
        ];

        foreach ($units as $data) {
            Unit::create($data);
        }
    }

    private function seedJabatans(): void
    {
        $jabatans = [
            ['nama_jabatan' => 'Kepala Bidang', 'kode_jabatan' => 'KABID', 'deskripsi' => 'Kepala bidang pengelola unit'],
            ['nama_jabatan' => 'Kepala Seksi', 'kode_jabatan' => 'KASI', 'deskripsi' => 'Kepala seksi di bawah kepala bidang'],
            ['nama_jabatan' => 'Staff', 'kode_jabatan' => 'STAFF', 'deskripsi' => 'Staff pelaksana tugas operasional'],
            ['nama_jabatan' => 'Operator', 'kode_jabatan' => 'OPR', 'deskripsi' => 'Operator sistem dan input data'],
        ];

        foreach ($jabatans as $data) {
            Jabatan::create($data);
        }
    }

    private function seedPegawais(): void
    {
        $pegawais = [
            ['user_id' => 1, 'unit_id' => 1, 'jabatan_id' => 1, 'nip' => '198001011', 'nama_lengkap' => 'Super Admin', 'telepon' => '081200000001'],
            ['user_id' => 2, 'unit_id' => 1, 'jabatan_id' => 1, 'nip' => '198501012', 'nama_lengkap' => 'Admin Samsat', 'telepon' => '081200000002'],
            ['user_id' => 3, 'unit_id' => 2, 'jabatan_id' => 2, 'nip' => '199001013', 'nama_lengkap' => 'BPKA Officer', 'telepon' => '081200000003'],
        ];

        foreach ($pegawais as $data) {
            Pegawai::create($data);
        }
    }

    private function seedPerusahaans(): void
    {
        Perusahaan::create([
            'nama_perusahaan' => 'PT. Aceh Mulia Sejahtera',
            'nib' => '1234567890123',
            'alamat' => 'Jl. Tgk. Daud Beureueh No. 1, Banda Aceh',
            'telepon' => '0651-123456',
            'email' => 'info@acehmulia.co.id',
            'penanggung_jawab' => 'Dr. Ir. H. Muhammad Rizal',
            'status' => 'aktif',
        ]);

        Perusahaan::create([
            'nama_perusahaan' => 'CV. Nanggroe Jaya',
            'nib' => '9876543210987',
            'alamat' => 'Jl. Hasanuddin No. 45, Banda Aceh',
            'telepon' => '0651-654321',
            'email' => 'contact@nanggroejaya.co.id',
            'penanggung_jawab' => 'H. Ismail Ibrahim',
            'status' => 'aktif',
        ]);
    }

    private function seedUsers(): void
    {
        $users = [
            ['name' => 'Super Admin', 'email' => 'superadmin@samsatpeduli.id', 'role' => 'super-admin', 'perusahaan_id' => null],
            ['name' => 'Admin Samsat', 'email' => 'admin@samsatpeduli.id', 'role' => 'admin', 'perusahaan_id' => null],
            ['name' => 'BPKA Officer', 'email' => 'bpka@samsatpeduli.id', 'role' => 'admin', 'perusahaan_id' => null],
            ['name' => 'CSR Aceh Mulia', 'email' => 'csr1@samsatpeduli.id', 'role' => 'csr', 'perusahaan_id' => 1],
            ['name' => 'CSR Nanggroe', 'email' => 'csr2@samsatpeduli.id', 'role' => 'csr', 'perusahaan_id' => 2],
            ['name' => 'Ahmad Disabilitas', 'email' => 'wp1@example.com', 'role' => 'wajib-pajak', 'perusahaan_id' => null],
            ['name' => 'Siti Disabilitas', 'email' => 'wp2@example.com', 'role' => 'wajib-pajak', 'perusahaan_id' => null],
        ];

        foreach ($users as $data) {
            $roleName = $data['role'];
            unset($data['role']);

            $user = User::create([
                ...$data,
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]);

            $role = Role::where('name', $roleName)->first();
            $user->roles()->attach($role);
        }
    }

    private function seedWajibPajaks(): void
    {
        $bpka = User::where('email', 'bpka@samsatpeduli.id')->first();

        $wpData = [
            [
                'user_id' => 6,
                'nik' => '1101010101800001',
                'nama_lengkap' => 'Ahmad Disabilitas',
                'tempat_lahir' => 'Banda Aceh',
                'tanggal_lahir' => '1980-01-15',
                'jenis_disabilitas' => 'fisik',
                'alamat' => 'Jl. Teuku Umar No. 10, Banda Aceh',
                'telepon' => '081234567890',
                'status_verifikasi' => 'terdaftar_sirehsos',
                'bpka_id' => $bpka->id,
                'verified_at' => now(),
                'catatan_verifikasi' => 'Data valid, sudah terverifikasi.',
            ],
            [
                'user_id' => 7,
                'nik' => '1101010101850002',
                'nama_lengkap' => 'Siti Disabilitas',
                'tempat_lahir' => 'Aceh Besar',
                'tanggal_lahir' => '1985-05-20',
                'jenis_disabilitas' => 'netra',
                'alamat' => 'Jl. Pocut Baren No. 5, Aceh Besar',
                'telepon' => '081298765432',
                'status_verifikasi' => 'terdaftar_sirehsos',
                'bpka_id' => $bpka->id,
                'verified_at' => now(),
                'catatan_verifikasi' => 'Data valid, sudah terverifikasi.',
            ],
            [
                'user_id' => 2,
                'nik' => '1101010101900003',
                'nama_lengkap' => 'Budi Hartono',
                'tempat_lahir' => 'Sigli',
                'tanggal_lahir' => '1990-08-10',
                'jenis_disabilitas' => 'rungu',
                'alamat' => 'Jl. Merdeka No. 22, Sigli',
                'telepon' => '085277889900',
                'status_verifikasi' => 'pending',
                'bpka_id' => null,
            ],
            [
                'user_id' => 2,
                'nik' => '1101010101750004',
                'nama_lengkap' => 'Zainab Abbas',
                'tempat_lahir' => 'Lhokseumawe',
                'tanggal_lahir' => '1975-12-03',
                'jenis_disabilitas' => 'berbagai',
                'alamat' => 'Jl. Sudirman No. 88, Lhokseumawe',
                'telepon' => '085211223344',
                'status_verifikasi' => 'pending',
                'bpka_id' => null,
                'catatan_verifikasi' => 'Menunggu verifikasi BPKA.',
            ],
            [
                'user_id' => 2,
                'nik' => '1101010101880005',
                'nama_lengkap' => 'Rizky Ramadhan',
                'tempat_lahir' => 'Calang',
                'tanggal_lahir' => '1988-03-17',
                'jenis_disabilitas' => 'wicara',
                'alamat' => 'Jl. Cut Nyak Dhien No. 15, Calang',
                'telepon' => '081399887766',
                'status_verifikasi' => 'ditolak',
                'bpka_id' => $bpka->id,
                'verified_at' => now(),
                'catatan_verifikasi' => 'Dokumen tidak lengkap.',
            ],
        ];

        foreach ($wpData as $data) {
            WajibPajak::create($data);
        }
    }

    private function seedKendaraans(): void
    {
        $kendaraans = [
            ['wajib_pajak_id' => 1, 'nomor_polisi' => 'BL 1234 AB', 'merek' => 'Honda', 'tipe' => 'Beat', 'tahun_pembuatan' => 2019, 'cc' => 110, 'bahan_bakar' => 'bensin'],
            ['wajib_pajak_id' => 1, 'nomor_polisi' => 'BL 5678 CD', 'merek' => 'Yamaha', 'tipe' => 'NMAX', 'tahun_pembuatan' => 2020, 'cc' => 155, 'bahan_bakar' => 'bensin'],
            ['wajib_pajak_id' => 2, 'nomor_polisi' => 'BL 9012 EF', 'merek' => 'Suzuki', 'tipe' => 'Address', 'tahun_pembuatan' => 2018, 'cc' => 125, 'bahan_bakar' => 'bensin'],
            ['wajib_pajak_id' => 2, 'nomor_polisi' => 'BL 3456 GH', 'merek' => 'Toyota', 'tipe' => 'Avanza', 'tahun_pembuatan' => 2017, 'cc' => 1500, 'bahan_bakar' => 'bensin'],
            ['wajib_pajak_id' => 3, 'nomor_polisi' => 'BL 7890 IJ', 'merek' => 'Honda', 'tipe' => 'Vario', 'tahun_pembuatan' => 2021, 'cc' => 160, 'bahan_bakar' => 'bensin'],
            ['wajib_pajak_id' => 4, 'nomor_polisi' => 'BL 2345 KL', 'merek' => 'Daihatsu', 'tipe' => 'Xenia', 'tahun_pembuatan' => 2016, 'cc' => 1500, 'bahan_bakar' => 'bensin'],
        ];

        foreach ($kendaraans as $data) {
            Kendaraan::create($data);
        }
    }

    private function seedPajakKendaraans(): void
    {
        $pajaks = [
            ['wajib_pajak_id' => 1, 'kendaraan_id' => 1, 'tahun_pajak' => 2026, 'nominal_pokok' => 150000, 'nominal_sanksi' => 0, 'nominal_total' => 150000, 'status' => 'menunggu_donasi', 'jatuh_tempo' => '2026-06-30'],
            ['wajib_pajak_id' => 1, 'kendaraan_id' => 2, 'tahun_pajak' => 2026, 'nominal_pokok' => 250000, 'nominal_sanksi' => 50000, 'nominal_total' => 300000, 'status' => 'lunas', 'jatuh_tempo' => '2026-03-15', 'processed_by' => 3, 'processed_at' => now()],
            ['wajib_pajak_id' => 2, 'kendaraan_id' => 3, 'tahun_pajak' => 2026, 'nominal_pokok' => 200000, 'nominal_sanksi' => 0, 'nominal_total' => 200000, 'status' => 'belum_bayar', 'jatuh_tempo' => '2026-07-20'],
            ['wajib_pajak_id' => 2, 'kendaraan_id' => 4, 'tahun_pajak' => 2026, 'nominal_pokok' => 800000, 'nominal_sanksi' => 200000, 'nominal_total' => 1000000, 'status' => 'menunggu_donasi', 'jatuh_tempo' => '2026-05-10'],
            ['wajib_pajak_id' => 3, 'kendaraan_id' => 5, 'tahun_pajak' => 2026, 'nominal_pokok' => 180000, 'nominal_sanksi' => 0, 'nominal_total' => 180000, 'status' => 'belum_bayar', 'jatuh_tempo' => '2026-08-01'],
            ['wajib_pajak_id' => 4, 'kendaraan_id' => 6, 'tahun_pajak' => 2026, 'nominal_pokok' => 750000, 'nominal_sanksi' => 150000, 'nominal_total' => 900000, 'status' => 'donasi_diterima', 'jatuh_tempo' => '2026-04-30'],
        ];

        foreach ($pajaks as $data) {
            PajakKendaraan::create($data);
        }
    }

    private function seedDonasis(): void
    {
        $bpka = User::where('email', 'bpka@samsatpeduli.id')->first();

        $donasis = [
            ['pajak_kendaraan_id' => 2, 'wajib_pajak_id' => 1, 'csr_user_id' => 5, 'perusahaan_id' => 1, 'nominal_pajak' => 300000, 'nominal_donasi' => 150000, 'persentase' => 50.00, 'status' => 'dikonfirmasi', 'confirmed_by' => $bpka->id, 'confirmed_at' => now(), 'catatan' => 'Donasi CSR Q1 2026'],
            ['pajak_kendaraan_id' => 4, 'wajib_pajak_id' => 2, 'csr_user_id' => 6, 'perusahaan_id' => 2, 'nominal_pajak' => 1000000, 'nominal_donasi' => 500000, 'persentase' => 50.00, 'status' => 'pending'],
            ['pajak_kendaraan_id' => 6, 'wajib_pajak_id' => 4, 'csr_user_id' => 5, 'perusahaan_id' => 1, 'nominal_pajak' => 900000, 'nominal_donasi' => 450000, 'persentase' => 50.00, 'status' => 'dikonfirmasi', 'confirmed_by' => $bpka->id, 'confirmed_at' => now()],
            ['pajak_kendaraan_id' => 1, 'wajib_pajak_id' => 1, 'csr_user_id' => 6, 'perusahaan_id' => 2, 'nominal_pajak' => 150000, 'nominal_donasi' => 75000, 'persentase' => 50.00, 'status' => 'ditolak', 'confirmed_by' => $bpka->id, 'confirmed_at' => now(), 'catatan' => 'Dana CSR sudah habis untuk periode ini.'],
        ];

        foreach ($donasis as $data) {
            Donasi::create($data);
        }
    }

    private function seedJemputAntars(): void
    {
        $petugas = User::where('email', 'bpka@samsatpeduli.id')->first();

        $jemputAntars = [
            ['wajib_pajak_id' => 1, 'pajak_kendaraan_id' => 1, 'tipe' => 'jemput_notice_lama', 'alamat' => 'Jl. Teuku Umar No. 10, Banda Aceh', 'latitude' => 5.5511, 'longitude' => 95.3174, 'tanggal_request' => '2026-05-20', 'tanggal_jadwal' => '2026-05-25', 'status' => 'dijadwalkan', 'petugas_id' => $petugas->id],
            ['wajib_pajak_id' => 2, 'pajak_kendaraan_id' => 3, 'tipe' => 'antar_notice_baru', 'alamat' => 'Jl. Pocut Baren No. 5, Aceh Besar', 'latitude' => 5.5480, 'longitude' => 95.3200, 'tanggal_request' => '2026-05-18', 'tanggal_jadwal' => '2026-05-22', 'status' => 'selesai', 'petugas_id' => $petugas->id, 'catatan' => 'Notice sudah diterima oleh wajib pajak.'],
            ['wajib_pajak_id' => 2, 'pajak_kendaraan_id' => 4, 'tipe' => 'jemput_notice_lama', 'alamat' => 'Jl. Pocut Baren No. 5, Aceh Besar', 'tanggal_request' => '2026-05-22', 'status' => 'pending'],
        ];

        foreach ($jemputAntars as $data) {
            JemputAntar::create($data);
        }
    }

    private function seedNotifikasis(): void
    {
        $notifikasis = [
            ['user_id' => 6, 'tipe' => 'info', 'judul' => 'Verifikasi Berhasil', 'pesan' => 'Data Anda telah berhasil diverifikasi dan terdaftar di SIREHSOS.'],
            ['user_id' => 6, 'tipe' => 'donasi', 'judul' => 'Donasi Dikonfirmasi', 'pesan' => 'Donasi CSR dari PT. Aceh Mulia Sejahtera untuk pajak kendaraan BL 5678 CD telah dikonfirmasi.'],
            ['user_id' => 7, 'tipe' => 'info', 'judul' => 'Verifikasi Berhasil', 'pesan' => 'Data Anda telah berhasil diverifikasi dan terdaftar di SIREHSOS.'],
            ['user_id' => 7, 'tipe' => 'donasi', 'judul' => 'Donasi Menunggu Konfirmasi', 'pesan' => 'Donasi CSR dari CV. Nanggroe Jaya untuk pajak kendaraan BL 3456 GH sedang menunggu konfirmasi.'],
            ['user_id' => 1, 'tipe' => 'sistem', 'judul' => 'Selamat Datang', 'pesan' => 'Selamat datang di Samsat Peduli! Anda login sebagai Super Admin.'],
            ['user_id' => 3, 'tipe' => 'jemput_antar', 'judul' => 'Jadwal Jemput Antar', 'pesan' => 'Anda memiliki jadwal jemput notice pada tanggal 25 Mei 2026 di Jl. Teuku Umar No. 10.'],
            ['user_id' => 3, 'tipe' => 'sistem', 'judul' => 'Donasi Baru', 'pesan' => 'Ada donasi baru yang menunggu konfirmasi Anda.'],
        ];

        foreach ($notifikasis as $data) {
            Notifikasi::create($data);
        }
    }

    private function seedGaleriDonasis(): void
    {
        $galeris = [
            [
                'judul' => 'PT. Aceh Mulia Sejahtera',
                'sub_judul' => 'Donasi CSR Q1 2026',
                'deskripsi' => 'Membantu 5 wajib pajak disabilitas melunasi pajak kendaraan bermotor di wilayah Banda Aceh.',
                'gradient_from' => 'from-blue-500',
                'gradient_to' => 'to-blue-700',
                'icon_name' => 'building',
                'urutan' => 1,
                'aktif' => true,
            ],
            [
                'judul' => 'CV. Nanggroe Jaya',
                'sub_judul' => 'Donasi CSR Q1 2026',
                'deskripsi' => 'Berpartisipasi dalam program donasi untuk membantu WP disabilitas di kecamatan Aceh Besar.',
                'gradient_from' => 'from-amber-400',
                'gradient_to' => 'to-amber-600',
                'icon_name' => 'heart',
                'urutan' => 2,
                'aktif' => true,
            ],
            [
                'judul' => 'Serah Terima Notice',
                'sub_judul' => 'Layanan Antar ke Alamat WP',
                'deskripsi' => 'Notice pajak yang sudah lunas diantar langsung ke alamat WP disabilitas melalui layanan jemput/antar.',
                'gradient_from' => 'from-blue-600',
                'gradient_to' => 'to-indigo-700',
                'icon_name' => 'document',
                'urutan' => 3,
                'aktif' => true,
            ],
            [
                'judul' => 'Verifikasi BPKA',
                'sub_judul' => 'Proses Verifikasi Data WP',
                'deskripsi' => 'BPKA memverifikasi data dan dokumen WP disabilitas yang terdaftar di SIREHSOS.',
                'gradient_from' => 'from-emerald-500',
                'gradient_to' => 'to-teal-600',
                'icon_name' => 'check-circle',
                'urutan' => 4,
                'aktif' => true,
            ],
            [
                'judul' => 'Sosialisasi Program',
                'sub_judul' => 'Sosialisasi ke Perusahaan',
                'deskripsi' => 'Sosialisasi program Samsat Peduli kepada perusahaan untuk mendapatkan donatur CSR.',
                'gradient_from' => 'from-violet-500',
                'gradient_to' => 'to-purple-700',
                'icon_name' => 'users',
                'urutan' => 5,
                'aktif' => true,
            ],
            [
                'judul' => 'Pajak Lunas',
                'sub_judul' => 'WP Disabilitas Terbantu',
                'deskripsi' => 'Wajib pajak penyandang disabilitas yang berhasil dibantu melunasi pajak kendaraannya.',
                'gradient_from' => 'from-rose-500',
                'gradient_to' => 'to-pink-600',
                'icon_name' => 'calendar',
                'urutan' => 6,
                'aktif' => true,
            ],
        ];

        foreach ($galeris as $data) {
            GaleriDonasi::create($data);
        }
    }
}
