<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pajak_kendaraans', function (Blueprint $table) {
            $table->decimal('pkb_pokok', 15, 2)->nullable()->after('nominal_total');
            $table->decimal('pkb_sanksi', 15, 2)->nullable()->after('pkb_pokok');
            $table->decimal('opsen_pkb_pokok', 15, 2)->nullable()->after('pkb_sanksi');
            $table->decimal('opsen_pkb_sanksi', 15, 2)->nullable()->after('opsen_pkb_pokok');
            $table->decimal('swdkllj_pokok', 15, 2)->nullable()->after('opsen_pkb_sanksi');
            $table->decimal('swdkllj_sanksi', 15, 2)->nullable()->after('swdkllj_pokok');
        });
    }

    public function down(): void
    {
        Schema::table('pajak_kendaraans', function (Blueprint $table) {
            $table->dropColumn([
                'pkb_pokok', 'pkb_sanksi',
                'opsen_pkb_pokok', 'opsen_pkb_sanksi',
                'swdkllj_pokok', 'swdkllj_sanksi',
            ]);
        });
    }
};
