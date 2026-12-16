<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cortes_caja', function (Blueprint $table) {
            if (!Schema::hasColumn('cortes_caja', 'tipo_corte')) {
                $table->string('tipo_corte', 10)->default('caja')->after('turno');
            }
            if (!Schema::hasColumn('cortes_caja', 'folio')) {
                $table->string('folio', 30)->nullable()->after('tipo_corte');
            }
            if (!Schema::hasColumn('cortes_caja', 'fondo_inicial')) {
                $table->decimal('fondo_inicial', 12, 2)->default(0)->after('ventas_credito');
            }
            if (!Schema::hasColumn('cortes_caja', 'entradas_caja')) {
                $table->decimal('entradas_caja', 12, 2)->default(0)->after('fondo_inicial');
            }
            if (!Schema::hasColumn('cortes_caja', 'retiros_caja')) {
                $table->decimal('retiros_caja', 12, 2)->default(0)->after('entradas_caja');
            }
            if (!Schema::hasColumn('cortes_caja', 'total_ventas')) {
                $table->decimal('total_ventas', 12, 2)->default(0)->after('retiros_caja');
            }
            if (!Schema::hasColumn('cortes_caja', 'subtotal')) {
                $table->decimal('subtotal', 12, 2)->default(0)->after('total_ventas');
            }
            if (!Schema::hasColumn('cortes_caja', 'iva')) {
                $table->decimal('iva', 12, 2)->default(0)->after('subtotal');
            }
            if (!Schema::hasColumn('cortes_caja', 'total_documentos')) {
                $table->unsignedInteger('total_documentos')->default(0)->after('iva');
            }
            if (!Schema::hasColumn('cortes_caja', 'otros_pagos')) {
                $table->decimal('otros_pagos', 12, 2)->default(0)->after('total_documentos');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cortes_caja', function (Blueprint $table) {
            $cols = ['tipo_corte', 'folio', 'fondo_inicial', 'entradas_caja', 'retiros_caja',
                'total_ventas', 'subtotal', 'iva', 'total_documentos', 'otros_pagos'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('cortes_caja', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
