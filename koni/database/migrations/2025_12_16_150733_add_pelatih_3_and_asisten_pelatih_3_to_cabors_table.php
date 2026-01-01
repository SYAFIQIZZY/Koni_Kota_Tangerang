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
            $table->string('pelatih_3')->nullable()->after('pelatih_2');
            $table->string('asisten_pelatih_3')->nullable()->after('asisten_pelatih_2');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cabors', function (Blueprint $table) {
            $table->dropColumn(['pelatih_3', 'asisten_pelatih_3']);
        });
    }
};
