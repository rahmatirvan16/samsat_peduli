<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pajak_kendaraan_id')->constrained('pajak_kendaraans')->cascadeOnDelete();
            $table->foreignId('wajib_pajak_id')->constrained('wajib_pajaks')->cascadeOnDelete();
            $table->foreignId('csr_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('perusahaan_id')->constrained('perusahaans')->cascadeOnDelete();
            $table->decimal('nominal_pajak', 15, 2);
            $table->decimal('nominal_donasi', 15, 2);
            $table->decimal('persentase', 5, 2)->default(50.00);
            $table->string('bukti_transfer_path')->nullable();
            $table->enum('status', ['pending', 'dikonfirmasi', 'ditolak'])->default('pending');
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('confirmed_at')->nullable();
            $table->text('catatan')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasis');
    }
};
