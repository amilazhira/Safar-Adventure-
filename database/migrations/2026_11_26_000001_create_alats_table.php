<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alats', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('kategori');
            $table->string('ukuran')->nullable();
            $table->string('kondisi')->default('Baik');
            $table->unsignedInteger('stok_tersedia')->default(0);
            $table->unsignedInteger('stok_total')->default(0);
            $table->unsignedInteger('harga_per_hari')->default(0);
            $table->string('status')->default('Tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alats');
    }
};
