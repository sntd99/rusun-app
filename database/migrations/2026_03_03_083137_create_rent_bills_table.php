<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rent_bills', function (Blueprint $table) {
            $table->id();

            $table->string('invoice_no')->unique();
            $table->string('trx_no')->unique();

            $table->foreignId('penyewa_id')->constrained('penyewas')->restrictOnDelete();
            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();

            $table->unsignedTinyInteger('bulan'); // 1-12
            $table->unsignedSmallInteger('tahun');

            $table->decimal('jumlah', 12, 2);

            $table->enum('status', ['lunas', 'belum'])->default('belum')->index();
            $table->date('tanggal_bayar')->nullable();
            $table->string('metode_bayar')->nullable(); // cash/transfer/qris/dll

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['penyewa_id', 'bulan', 'tahun']); // 1 penyewa 1 tagihan per bulan
            $table->index(['tahun', 'bulan', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rent_bills');
    }
};
