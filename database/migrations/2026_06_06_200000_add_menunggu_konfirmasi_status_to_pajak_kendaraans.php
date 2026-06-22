<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // MODIFY COLUMN hanya didukung MySQL — SQLite pakai TEXT sehingga skip
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE pajak_kendaraans MODIFY COLUMN status ENUM('belum_bayar','menunggu_donasi','donasi_diterima','menunggu_konfirmasi','lunas','dibatalkan') DEFAULT 'belum_bayar'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE pajak_kendaraans MODIFY COLUMN status ENUM('belum_bayar','menunggu_donasi','donasi_diterima','lunas','dibatalkan') DEFAULT 'belum_bayar'");
        }
    }
};
