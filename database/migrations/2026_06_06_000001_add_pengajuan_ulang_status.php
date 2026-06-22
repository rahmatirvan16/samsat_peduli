<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wajib_pajaks', function (Blueprint $table) {
            $table->enum('status_verifikasi', [
                'pending',
                'belum_tersirehsos',
                'terdaftar_sirehsos',
                'ditolak',
                'pengajuan_ulang',
            ])->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('wajib_pajaks', function (Blueprint $table) {
            $table->enum('status_verifikasi', [
                'pending',
                'belum_tersirehsos',
                'terdaftar_sirehsos',
                'ditolak',
            ])->default('pending')->change();
        });
    }
};
