<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * La tabla de proveedores no tenía columnas de fecha. Para la pantalla
 * "Administrar Proveedores" se necesita mostrar la fecha de creación y
 * la última compra. Se agregan created_at/updated_at (nullable) y se
 * rellena created_at con la primera compra registrada (o la fecha actual
 * si aún no tiene compras), sin tocar ningún dato previo.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('proveedores', function (Blueprint $table) {
            if (!Schema::hasColumn('proveedores', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('proveedores', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        DB::table('proveedores')->whereNull('created_at')->update([
            'created_at' => DB::raw(
                'COALESCE((SELECT MIN(c.created_at) FROM compras c ' .
                'WHERE c.proveedor_id = proveedores.id AND c.estado = \'completada\'), NOW())'
            ),
            'updated_at' => DB::raw('NOW()'),
        ]);
    }

    public function down(): void
    {
        Schema::table('proveedores', function (Blueprint $table) {
            if (Schema::hasColumn('proveedores', 'created_at')) {
                $table->dropColumn('created_at');
            }
            if (Schema::hasColumn('proveedores', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }
};
