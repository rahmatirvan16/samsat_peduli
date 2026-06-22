<?php

namespace App\Helpers;

use App\Models\Notifikasi;
use App\Models\User;

class NotifikasiHelper
{
    public static function kirim(int $userId, string $tipe, string $judul, string $pesan): Notifikasi
    {
        return Notifikasi::create([
            'user_id' => $userId,
            'tipe' => $tipe,
            'judul' => $judul,
            'pesan' => $pesan,
        ]);
    }

    public static function kirimKeRole(string $role, string $tipe, string $judul, string $pesan): void
    {
        $users = User::whereHas('roles', fn($q) => $q->where('name', $role))->get();

        foreach ($users as $user) {
            self::kirim($user->id, $tipe, $judul, $pesan);
        }
    }

    public static function kirimKeSemuaCsr(string $tipe, string $judul, string $pesan): void
    {
        self::kirimKeRole('csr', $tipe, $judul, $pesan);
    }

    public static function kirimKeBpka(string $tipe, string $judul, string $pesan): void
    {
        // Admin/BPKA sudah merge — kirim ke role 'admin'
        self::kirimKeRole('admin', $tipe, $judul, $pesan);
    }
}
