<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * La pantalla de Vencimientos necesita identificar la bodega de cada lote,
 * registrar promociones para dar salida al stock próximo a caducar y dejar
 * constancia de los lotes retirados. Son columnas nuevas y opcionales: no
 * se altera ningún dato existente de productos ni de lotes.
 */
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('lotes')) return;

        Schema::table('lotes', function (Blueprint $table) {
            if (!Schema::hasColumn('lotes', 'bodega')) {
                $table->string('bodega', 80)->nullable()->after('numero_lote');
            }
            if (!Schema::hasColumn('lotes', 'promocion_activa')) {
                $table->boolean('promocion_activa')->default(false)->after('fecha_vencimiento');
            }
            if (!Schema::hasColumn('lotes', 'promocion_descuento')) {
                $table->decimal('promocion_descuento', 5, 2)->nullable()->after('promocion_activa');
            }
            if (!Schema::hasColumn('lotes', 'promocion_hasta')) {
                $table->date('promocion_hasta')->nullable()->after('promocion_descuento');
            }
            if (!Schema::hasColumn('lotes', 'retirado_at')) {
                $table->timestamp('retirado_at')->nullable()->after('promocion_hasta');
            }
        });

        // Los lotes que ya existían se muestran en la bodega principal.
        DB::table('lotes')->whereNull('bodega')->update(['bodega' => 'Bodega Principal']);
    }

    public function down(): void
    {
        if (!Schema::hasTable('lotes')) return;

        Schema::table('lotes', function (Blueprint $table) {
            foreach (['retirado_at', 'promocion_hasta', 'promocion_descuento', 'promocion_activa', 'bodega'] as $col) {
                if (Schema::hasColumn('lotes', $col)) $table->dropColumn($col);
            }
        });
    }
};
