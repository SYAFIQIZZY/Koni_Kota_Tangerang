<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengumumen', function (Blueprint $table) {
            $table->string('file')->nullable()->after('konten'); // PDF file path
            $table->string('file_name')->nullable()->after('file'); // Original file name
        });
    }

    public function down(): void
    {
        Schema::table('pengumumen', function (Blueprint $table) {
            $table->dropColumn(['file', 'file_name']);
        });
    }
};

