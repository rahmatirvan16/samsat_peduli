<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pajak_kendaraans', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('keterangan');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->text('alamat_lokasi')->nullable()->after('longitude');
        });
    }

    public function down(): void
    {
        Schema::table('pajak_kendaraans', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'alamat_lokasi']);
        });
    }
};
