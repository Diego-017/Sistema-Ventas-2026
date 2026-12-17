<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('cargas_inventario', 'doc_respaldo')) {
            Schema::table('cargas_inventario', function (Blueprint $t) {
                $t->string('doc_respaldo', 60)->nullable()->after('tipo');
                $t->date('fecha')->nullable()->after('doc_respaldo');
                $t->text('observaciones')->nullable()->after('sucursal');
                $t->integer('unidades')->default(0)->after('total');
            });
        }

        // Permitir el estado "borrador" (aún no afecta stock ni lotes).
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE cargas_inventario MODIFY COLUMN estado ENUM('borrador','completada','anulada') NOT NULL DEFAULT 'completada'");
        }

        DB::table('cargas_inventario')->whereNull('fecha')->update([
            'fecha' => DB::raw('DATE(created_at)'),
        ]);

        if (!Schema::hasColumn('carga_inventario_items', 'sku')) {
            Schema::table('carga_inventario_items', function (Blueprint $t) {
                $t->string('sku', 60)->nullable()->after('producto_id');
                $t->decimal('factor', 10, 2)->default(1)->after('cantidad');
                $t->integer('unidades')->default(0)->after('factor');
            });
        }

        DB::table('carga_inventario_items')->where('unidades', 0)->update([
            'unidades' => DB::raw('ROUND(cantidad * factor)'),
        ]);

        foreach (DB::table('cargas_inventario')->pluck('id') as $cargaId) {
            $unidades = (int) DB::table('carga_inventario_items')->where('carga_id', $cargaId)->sum('unidades');
            DB::table('cargas_inventario')->where('id', $cargaId)->update(['unidades' => $unidades]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('carga_inventario_items', 'sku')) {
            Schema::table('carga_inventario_items', function (Blueprint $t) {
                $t->dropColumn(['sku', 'factor', 'unidades']);
            });
        }

        if (Schema::hasColumn('cargas_inventario', 'doc_respaldo')) {
            Schema::table('cargas_inventario', function (Blueprint $t) {
                $t->dropColumn(['doc_respaldo', 'fecha', 'observaciones', 'unidades']);
            });
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE cargas_inventario MODIFY COLUMN estado ENUM('completada','anulada') NOT NULL DEFAULT 'completada'");
        }
    }
};
