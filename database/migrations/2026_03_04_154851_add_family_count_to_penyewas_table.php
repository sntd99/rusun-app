<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('penyewas', function (Blueprint $table) {
            $table->unsignedInteger('jumlah_anggota_keluarga')->default(1)->after('tanggal_masuk');
        });
    }

    public function down(): void
    {
        Schema::table('penyewas', function (Blueprint $table) {
            $table->dropColumn('jumlah_anggota_keluarga');
        });
    }
};
