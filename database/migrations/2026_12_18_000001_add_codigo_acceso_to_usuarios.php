<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            if (!Schema::hasColumn('usuarios', 'codigo_acceso')) {
                $table->string('codigo_acceso', 30)->nullable()->unique()->after('pin_longitud');
            }
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            if (Schema::hasColumn('usuarios', 'codigo_acceso')) {
                $table->dropUnique(['codigo_acceso']);
                $table->dropColumn('codigo_acceso');
            }
        });
    }
};
