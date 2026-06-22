<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wajib_pajaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nik')->unique();
            $table->string('nama_lengkap');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_disabilitas', ['fisik', 'netra', 'rungu', 'wicara', 'mental', 'berbagai']);
            $table->text('alamat');
            $table->string('telepon');
            $table->string('foto_ktp_path')->nullable();
            $table->string('foto_surat_disabilitas_path')->nullable();
            $table->enum('status_verifikasi', ['pending', 'belum_tersirehsos', 'divalidasi_tksk', 'terdaftar_sirehsos', 'ditolak'])->default('pending');
            $table->foreignId('tksk_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('bpka_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wajib_pajaks');
    }
};
