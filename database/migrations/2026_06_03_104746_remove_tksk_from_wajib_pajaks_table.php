<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update data: kembalikan divalidasi_tksk ke pending
        DB::table('wajib_pajaks')
            ->where('status_verifikasi', 'divalidasi_tksk')
            ->update(['status_verifikasi' => 'pending']);

        Schema::table('wajib_pajaks', function (Blueprint $table) {
            // Ubah enum: hapus 'divalidasi_tksk'
            $table->enum('status_verifikasi', ['pending', 'belum_tersirehsos', 'terdaftar_sirehsos', 'ditolak'])
                ->default('pending')
                ->change();

            // Drop foreign key dan kolom tksk_id
            $table->dropForeign(['tksk_id']);
            $table->dropColumn('tksk_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wajib_pajaks', function (Blueprint $table) {
            // Kembalikan enum dengan divalidasi_tksk
            $table->enum('status_verifikasi', ['pending', 'belum_tersirehsos', 'divalidasi_tksk', 'terdaftar_sirehsos', 'ditolak'])
                ->default('pending')
                ->change();

            // Tambah kembali kolom tksk_id
            $table->foreignId('tksk_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }
};
