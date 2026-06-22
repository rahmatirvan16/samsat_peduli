<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add jenis_kendaraan and foto_stnk_path to kendaraans, make old detail fields nullable
        Schema::table('kendaraans', function (Blueprint $table) {
            $table->enum('jenis_kendaraan', ['motor', 'mobil'])->nullable()->after('nomor_polisi');
            $table->string('foto_stnk_path')->nullable()->after('bahan_bakar');
        });
        Schema::table('kendaraans', function (Blueprint $table) {
            $table->string('merek')->nullable()->change();
            $table->string('tipe')->nullable()->change();
            $table->integer('tahun_pembuatan')->nullable()->change();
        });

        // Make pajak detail fields nullable (officer fills them later from uploaded photo)
        Schema::table('pajak_kendaraans', function (Blueprint $table) {
            $table->integer('tahun_pajak')->nullable()->change();
            $table->decimal('nominal_pokok', 15, 2)->nullable()->change();
            $table->decimal('nominal_sanksi', 15, 2)->nullable()->change();
            $table->decimal('nominal_total', 15, 2)->nullable()->change();
        });

        // Add location fields to wajib_pajaks for pickup/delivery
        Schema::table('wajib_pajaks', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('catatan_verifikasi');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->text('alamat_lokasi')->nullable()->after('longitude');
        });
    }

    public function down(): void
    {
        Schema::table('wajib_pajaks', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'alamat_lokasi']);
        });

        Schema::table('pajak_kendaraans', function (Blueprint $table) {
            $table->integer('tahun_pajak')->nullable(false)->change();
            $table->decimal('nominal_pokok', 15, 2)->nullable(false)->change();
            $table->decimal('nominal_sanksi', 15, 2)->nullable(false)->change();
            $table->decimal('nominal_total', 15, 2)->nullable(false)->change();
        });

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->string('merek')->nullable(false)->change();
            $table->string('tipe')->nullable(false)->change();
            $table->integer('tahun_pembuatan')->nullable(false)->change();
            $table->dropColumn(['jenis_kendaraan', 'foto_stnk_path']);
        });
    }
};
