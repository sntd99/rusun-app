<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('electricity_tokens', function (Blueprint $table) {
            $table->id();

            $table->string('trx_no')->unique();

            $table->foreignId('unit_id')->constrained('units')->restrictOnDelete();

            $table->decimal('jumlah_token', 10, 2); // jumlah kWh / token
            $table->decimal('nominal', 12, 2);

            $table->date('tanggal_input');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['unit_id', 'tanggal_input']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('electricity_tokens');
    }
};
