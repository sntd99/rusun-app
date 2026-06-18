<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('electric_tokens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('unit_id')->constrained('units');
            $table->date('tanggal_transaksi')->index();

            // Mirip contoh: serial no, token key
            $table->string('serial_no', 50)->nullable()->index();
            $table->string('token_key', 100)->nullable();

            $table->unsignedInteger('kwh')->nullable();
            $table->unsignedBigInteger('nominal')->default(0);

            // Nama pembeli (opsional, bisa isi nama penyewa/penghuni)
            $table->string('nama_pembeli', 150)->nullable();

            // status transaksi
            $table->enum('status', ['valid','invalid','reject'])->default('valid')->index();

            // audit
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');

            $table->timestamps();
            $table->softDeletes();

            // optional unique (jika token_key seharusnya unik)
            // $table->unique(['token_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('electric_tokens');
    }
};





