<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cargas_inventario')) {
            Schema::create('cargas_inventario', function (Blueprint $t) {
                $t->id();
                $t->string('codigo', 30)->unique();
                $t->string('concepto', 150)->default('CARGA DE INVENTARIO');
                $t->string('tipo', 30)->default('inventario_inicial');
                $t->string('sucursal', 150)->nullable();
                $t->decimal('total', 12, 2)->default(0);
                $t->enum('estado', ['completada', 'anulada'])->default('completada');
                $t->foreignId('usuario_id')->constrained('usuarios');
                $t->timestamps();
            });
        }

        if (!Schema::hasTable('carga_inventario_items')) {
            Schema::create('carga_inventario_items', function (Blueprint $t) {
                $t->id();
                $t->foreignId('carga_id')->constrained('cargas_inventario')->cascadeOnDelete();
                $t->foreignId('producto_id')->nullable()->constrained('productos')->nullOnDelete();
                $t->string('nombre_producto', 200);
                $t->integer('cantidad');
                $t->string('presentacion', 60)->default('Unidad');
                $t->decimal('costo', 10, 2)->default(0);
                $t->decimal('costo_iva', 12, 4)->default(0);
                $t->decimal('subtotal', 10, 2)->default(0);
                $t->decimal('precio_venta', 10, 2)->default(0);
                $t->string('lote', 80)->nullable();
                $t->date('vencimiento')->nullable();
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('carga_inventario_items');
        Schema::dropIfExists('cargas_inventario');
    }
};
