<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE impresoras MODIFY COLUMN tipo VARCHAR(30) NOT NULL DEFAULT 'termica'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE impresoras MODIFY COLUMN tipo ENUM('termica','laser','inkjet') NOT NULL DEFAULT 'termica'");
    }
};
