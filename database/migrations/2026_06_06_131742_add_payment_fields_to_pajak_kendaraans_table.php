<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

        Schema::table('pajak_kendaraans', function (Blueprint $table) {
            $table->enum('metode_pembayaran', ['manual', 'online'])->default('manual')->after('status');
            $table->enum('jenis_pembayaran', ['bpka_bayar', 'csr_bayar', 'sendiri_bayar'])->nullable()->after('metode_pembayaran');
            $table->string('bukti_pembayaran_path')->nullable()->after('jenis_pembayaran');
            $table->text('catatan_pembayaran')->nullable()->after('bukti_pembayaran_path');
            $table->timestamp('tanggal_pembayaran')->nullable()->after('catatan_pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pajak_kendaraans', function (Blueprint $table) {
            $table->dropColumn(['metode_pembayaran', 'jenis_pembayaran', 'bukti_pembayaran_path', 'catatan_pembayaran', 'tanggal_pembayaran']);
        });

        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE pajak_kendaraans MODIFY COLUMN status ENUM('belum_bayar','menunggu_donasi','donasi_diterima','lunas','dibatalkan') DEFAULT 'belum_bayar'");
        }
    }
};
