<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jemput_antars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wajib_pajak_id')->constrained('wajib_pajaks')->cascadeOnDelete();
            $table->foreignId('pajak_kendaraan_id')->constrained('pajak_kendaraans')->cascadeOnDelete();
            $table->enum('tipe', ['jemput_notice_lama', 'antar_notice_baru']);
            $table->text('alamat');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->date('tanggal_request');
            $table->date('tanggal_jadwal')->nullable();
            $table->enum('status', ['pending', 'dijadwalkan', 'dalam_perjalanan', 'selesai', 'dibatalkan'])->default('pending');
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jemput_antars');
    }
};
