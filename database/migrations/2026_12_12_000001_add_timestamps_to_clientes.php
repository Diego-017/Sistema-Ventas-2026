<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * La tabla de clientes no tenía columnas de fecha. Para la pantalla
 * "Administrar Clientes" se necesita mostrar la fecha de creación del
 * cliente y su última compra. Se agregan created_at/updated_at (nullable)
 * y se rellena created_at con la primera venta registrada del cliente
 * (o la fecha actual si aún no tiene ventas), sin tocar ningún dato previo.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            if (!Schema::hasColumn('clientes', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
            if (!Schema::hasColumn('clientes', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        DB::table('clientes')->whereNull('created_at')->update([
            'created_at' => DB::raw(
                'COALESCE((SELECT MIN(v.created_at) FROM ventas v ' .
                'WHERE v.cliente_id = clientes.id AND v.estado = \'completada\'), NOW())'
            ),
            'updated_at' => DB::raw('NOW()'),
        ]);
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            if (Schema::hasColumn('clientes', 'created_at')) {
                $table->dropColumn('created_at');
            }
            if (Schema::hasColumn('clientes', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }
};
