<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('rutas', 'codigo')) {
            Schema::table('rutas', function (Blueprint $t) {
                $t->string('codigo', 20)->nullable()->after('id');
                $t->string('sucursal', 150)->nullable()->after('descripcion');
                $t->string('zona', 200)->nullable()->after('sucursal');
                $t->string('estado', 30)->default('activa')->after('zona');
                $t->foreignId('usuario_id')->nullable()->after('estado')->constrained('usuarios')->nullOnDelete();
                $t->string('vehiculo', 100)->nullable()->after('usuario_id');
                $t->string('placa', 40)->nullable()->after('vehiculo');
                $t->time('hora_salida')->nullable()->after('placa');
                $t->json('dias')->nullable()->after('hora_salida');
                $t->decimal('meta_estimada', 12, 2)->default(0)->after('dias');
                $t->timestamp('liquidada_at')->nullable()->after('meta_estimada');
            });
        }

        // Asignar códigos a rutas existentes antes de crear el índice único.
        $i = 1;
        foreach (DB::table('rutas')->orderBy('id')->get(['id', 'codigo']) as $ruta) {
            if (!empty($ruta->codigo)) {
                continue;
            }
            do {
                $codigo = 'RUT-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT);
                $i++;
            } while (DB::table('rutas')->where('codigo', $codigo)->exists());

            DB::table('rutas')->where('id', $ruta->id)->update(['codigo' => $codigo]);
        }

        if (!Schema::hasIndex('rutas', 'rutas_codigo_unique')) {
            Schema::table('rutas', function (Blueprint $t) {
                $t->unique('codigo');
            });
        }

        if (!Schema::hasTable('ruta_paradas')) {
            Schema::create('ruta_paradas', function (Blueprint $t) {
                $t->id();
                $t->foreignId('ruta_id')->constrained('rutas')->cascadeOnDelete();
                $t->foreignId('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
                $t->string('nombre_cliente', 200);
                $t->text('direccion')->nullable();
                $t->string('telefono', 50)->nullable();
                $t->text('nota')->nullable();
                $t->decimal('monto_esperado', 12, 2)->default(0);
                $t->decimal('monto_cobrado', 12, 2)->default(0);
                $t->string('estado', 30)->default('pendiente');
                $t->integer('orden')->default(0);
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ruta_paradas');

        if (Schema::hasColumn('rutas', 'codigo')) {
            if (Schema::hasIndex('rutas', 'rutas_codigo_unique')) {
                Schema::table('rutas', function (Blueprint $t) {
                    $t->dropUnique('rutas_codigo_unique');
                });
            }
            Schema::table('rutas', function (Blueprint $t) {
                $t->dropColumn([
                    'codigo', 'sucursal', 'zona', 'estado', 'usuario_id',
                    'vehiculo', 'placa', 'hora_salida', 'dias', 'meta_estimada', 'liquidada_at',
                ]);
            });
        }
    }
};
