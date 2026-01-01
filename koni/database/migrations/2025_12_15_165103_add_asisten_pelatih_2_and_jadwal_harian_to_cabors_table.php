<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cabors', function (Blueprint $table) {
            $table->string('asisten_pelatih_2')->nullable()->after('asisten_pelatih');
            $table->string('jadwal_senin')->nullable()->after('jadwal_latihan');
            $table->string('jadwal_selasa')->nullable()->after('jadwal_senin');
            $table->string('jadwal_rabu')->nullable()->after('jadwal_selasa');
            $table->string('jadwal_kamis')->nullable()->after('jadwal_rabu');
            $table->string('jadwal_jumat')->nullable()->after('jadwal_kamis');
            $table->string('jadwal_sabtu')->nullable()->after('jadwal_jumat');
            $table->string('jadwal_minggu')->nullable()->after('jadwal_sabtu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cabors', function (Blueprint $table) {
            $table->dropColumn([
                'asisten_pelatih_2',
                'jadwal_senin',
                'jadwal_selasa',
                'jadwal_rabu',
                'jadwal_kamis',
                'jadwal_jumat',
                'jadwal_sabtu',
                'jadwal_minggu'
            ]);
        });
    }
};
