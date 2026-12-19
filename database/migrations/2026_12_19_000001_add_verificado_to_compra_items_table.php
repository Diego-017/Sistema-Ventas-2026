<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('compra_items', function (Blueprint $table) {
            if (!Schema::hasColumn('compra_items', 'verificado')) {
                $table->boolean('verificado')->default(false)->after('vencimiento');
            }
        });

        // Las compras ya finalizadas se consideran recibidas/verificadas.
        DB::table('compra_items')
            ->join('compras', 'compras.id', '=', 'compra_items.compra_id')
            ->where('compras.estado', 'completada')
            ->update(['compra_items.verificado' => 1]);
    }

    public function down(): void
    {
        Schema::table('compra_items', function (Blueprint $table) {
            if (Schema::hasColumn('compra_items', 'verificado')) {
                $table->dropColumn('verificado');
            }
        });
    }
};
