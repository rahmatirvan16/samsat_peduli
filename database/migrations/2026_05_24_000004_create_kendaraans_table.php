<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wajib_pajak_id')->constrained('wajib_pajaks')->cascadeOnDelete();
            $table->string('nomor_polisi')->unique();
            $table->string('merek');
            $table->string('tipe');
            $table->integer('tahun_pembuatan');
            $table->integer('cc')->nullable();
            $table->string('bahan_bakar')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraans');
    }
};
