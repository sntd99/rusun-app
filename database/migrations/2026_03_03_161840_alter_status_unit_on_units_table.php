<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("ALTER TABLE units MODIFY status_unit ENUM('kosong','terisi','maintenance') NOT NULL DEFAULT 'kosong'");
        DB::statement("ALTER TABLE units MODIFY kondisi ENUM('baik','rusak') NOT NULL DEFAULT 'baik'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE units MODIFY status_unit ENUM('kosong','terisi') NOT NULL DEFAULT 'kosong'");
        DB::statement("ALTER TABLE units MODIFY kondisi ENUM('baik','rusak') NOT NULL DEFAULT 'baik'");
    }
};
