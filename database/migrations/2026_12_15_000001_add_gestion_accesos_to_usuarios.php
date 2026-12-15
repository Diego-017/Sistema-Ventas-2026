<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $t) {
            // El rol operativo admite perfiles de caja, supervisión e inventario.
            $t->string('rol', 20)->default('vendedor')->change();
            $t->string('pin_hash')->nullable()->after('password');
            $t->unsignedTinyInteger('pin_longitud')->nullable()->after('pin_hash');
            $t->decimal('tope_descuento', 5, 2)->default(0)->after('rol');
            $t->string('caja', 100)->nullable()->after('sucursal');
            $t->string('turno', 50)->nullable()->after('caja');
            $t->json('permisos')->nullable()->after('turno');
            $t->timestamp('ultima_conexion')->nullable()->after('permisos');
            $t->string('ultima_ip', 45)->nullable()->after('ultima_conexion');
        });

        Schema::create('rol_permisos', function (Blueprint $t) {
            $t->id();
            $t->string('rol', 20);
            $t->string('permiso', 40);
            $t->boolean('activo')->default(true);
            $t->timestamps();
            $t->unique(['rol', 'permiso']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rol_permisos');

        Schema::table('usuarios', function (Blueprint $t) {
            $t->dropColumn([
                'pin_hash', 'pin_longitud', 'tope_descuento', 'caja',
                'turno', 'permisos', 'ultima_conexion', 'ultima_ip',
            ]);
            $t->enum('rol', ['admin', 'vendedor'])->default('vendedor')->change();
        });
    }
};
