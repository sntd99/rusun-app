<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penyewas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();

            $table->string('nama');
            $table->string('nik')->unique();
            $table->string('no_hp')->nullable();
            $table->text('alamat_asal')->nullable();

            $table->date('tanggal_masuk');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif')->index();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['unit_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewas');
    }
};
