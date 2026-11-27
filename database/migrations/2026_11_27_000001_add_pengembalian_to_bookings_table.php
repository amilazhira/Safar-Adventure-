<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dateTime('dikembalikan_pada')->nullable()->after('status');
            $table->string('kondisi_kembali')->nullable()->after('dikembalikan_pada');
            $table->unsignedInteger('denda')->default(0)->after('kondisi_kembali');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['dikembalikan_pada', 'kondisi_kembali', 'denda']);
        });
    }
};
