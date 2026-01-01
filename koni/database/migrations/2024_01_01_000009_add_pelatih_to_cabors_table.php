<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cabors', function (Blueprint $table) {
            $table->string('pelatih')->nullable()->after('ketua');
            $table->string('asisten_pelatih')->nullable()->after('pelatih');
        });
    }

    public function down(): void
    {
        Schema::table('cabors', function (Blueprint $table) {
            $table->dropColumn(['pelatih', 'asisten_pelatih']);
        });
    }
};

