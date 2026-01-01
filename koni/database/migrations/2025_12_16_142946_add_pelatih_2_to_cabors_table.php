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
            $table->string('pelatih_2')->nullable()->after('pelatih');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cabors', function (Blueprint $table) {
            $table->dropColumn('pelatih_2');
        });
    }
};
