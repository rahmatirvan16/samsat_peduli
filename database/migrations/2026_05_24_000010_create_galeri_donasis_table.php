<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeri_donasis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('sub_judul')->nullable();
            $table->text('deskripsi');
            $table->string('gambar_path')->nullable();
            $table->string('gradient_from', 20)->default('from-blue-500');
            $table->string('gradient_to', 20)->default('to-blue-700');
            $table->string('icon_name')->default('building');
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri_donasis');
    }
};
