<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penduduks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penyewa_id')->constrained('penyewas')->cascadeOnDelete();

            $table->string('nama');
            $table->string('nik')->unique();
            $table->enum('jenis_kelamin', ['L', 'P'])->index();
            $table->string('hubungan'); // Kepala Keluarga / Istri / Anak / dll

            $table->timestamps();
            $table->softDeletes();

            $table->index(['penyewa_id', 'jenis_kelamin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penduduks');
    }
};
