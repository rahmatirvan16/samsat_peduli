<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pajak_kendaraans', function (Blueprint $table) {
            $table->renameColumn('jatuh_tempo', 'masa_berlaku_pembayaran');
            $table->json('riwayat_nominal')->nullable()->after('masa_berlaku_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::table('pajak_kendaraans', function (Blueprint $table) {
            $table->dropColumn('riwayat_nominal');
            $table->renameColumn('masa_berlaku_pembayaran', 'jatuh_tempo');
        });
    }
};
