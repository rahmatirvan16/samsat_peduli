<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pajak_kendaraans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wajib_pajak_id')->constrained('wajib_pajaks')->cascadeOnDelete();
            $table->foreignId('kendaraan_id')->constrained('kendaraans')->cascadeOnDelete();
            $table->integer('tahun_pajak');
            $table->decimal('nominal_pokok', 15, 2);
            $table->decimal('nominal_sanksi', 15, 2)->default(0);
            $table->decimal('nominal_total', 15, 2);
            $table->enum('status', ['belum_bayar', 'menunggu_donasi', 'donasi_diterima', 'lunas', 'dibatalkan'])->default('belum_bayar');
            $table->date('jatuh_tempo')->nullable();
            $table->string('notice_path')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pajak_kendaraans');
    }
};
