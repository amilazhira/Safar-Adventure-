<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama_pelanggan');
            $table->string('telepon');
            $table->foreignId('alat_id')->constrained('alats')->restrictOnDelete();
            $table->unsignedInteger('jumlah')->default(1);
            $table->dateTime('tanggal_ambil');
            $table->date('tanggal_kembali');
            $table->unsignedInteger('total')->default(0);
            $table->string('status')->default('Dibooking');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
