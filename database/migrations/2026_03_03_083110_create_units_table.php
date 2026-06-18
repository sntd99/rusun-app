<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();

            $table->string('kode_unit')->unique();
            $table->string('tower')->index();
            $table->unsignedInteger('lantai')->index();
            $table->string('nomor_unit')->index();

            $table->string('no_kwh')->unique();
            $table->decimal('harga_sewa', 12, 2);

            $table->enum('kondisi', ['baik', 'rusak'])->default('baik')->index();
            $table->enum('status_unit', ['kosong', 'terisi', 'maintenance'])->default('kosong')->index();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tower', 'lantai', 'nomor_unit']); // mencegah duplikasi unit
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
