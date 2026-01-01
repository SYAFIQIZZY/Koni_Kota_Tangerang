<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cabors', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->string('singkatan')->nullable(); // PSSI, PBSI, etc
            $table->string('icon')->nullable(); // emoji or icon class
            $table->text('deskripsi')->nullable();
            $table->string('lokasi_latihan')->nullable();
            $table->string('jadwal_latihan')->nullable();
            $table->string('gambar')->nullable();
            $table->string('ketua')->nullable();
            $table->string('kontak')->nullable();
            $table->boolean('is_unggulan')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cabors');
    }
};

