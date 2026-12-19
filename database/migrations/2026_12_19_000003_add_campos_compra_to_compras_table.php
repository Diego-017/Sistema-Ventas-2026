<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('compras', function (Blueprint $table) {
            if (!Schema::hasColumn('compras', 'modo_documento')) {
                $table->string('modo_documento', 10)->nullable()->after('tipo_documento');
            }
            if (!Schema::hasColumn('compras', 'codigo_generacion')) {
                $table->string('codigo_generacion', 80)->nullable()->after('numero_documento');
            }
            if (!Schema::hasColumn('compras', 'fecha_ingreso')) {
                $table->date('fecha_ingreso')->nullable()->after('fecha_documento');
            }
            if (!Schema::hasColumn('compras', 'orden_compra')) {
                $table->string('orden_compra', 60)->nullable()->after('condicion_pago');
            }
            if (!Schema::hasColumn('compras', 'recibe_bodega')) {
                $table->string('recibe_bodega', 120)->nullable()->after('orden_compra');
            }
            if (!Schema::hasColumn('compras', 'total_factura')) {
                $table->decimal('total_factura', 12, 2)->nullable()->after('total');
            }
            if (!Schema::hasColumn('compras', 'adjunto')) {
                $table->string('adjunto', 255)->nullable()->after('notas');
            }
        });
    }

    public function down(): void
    {
        Schema::table('compras', function (Blueprint $table) {
            foreach (['adjunto', 'total_factura', 'recibe_bodega', 'orden_compra', 'fecha_ingreso', 'codigo_generacion', 'modo_documento'] as $col) {
                if (Schema::hasColumn('compras', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
