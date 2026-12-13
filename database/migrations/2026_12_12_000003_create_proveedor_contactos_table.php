<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * La pantalla de proveedores maneja varios contactos por proveedor
 * (Nombre, Cargo, Teléfono, Correo). Se crea una tabla hija sin tocar
 * los datos existentes; los campos antiguos (contacto/cargo_contacto)
 * se conservan por compatibilidad y se migran como primer contacto.
 */
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('proveedor_contactos')) {
            Schema::create('proveedor_contactos', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('proveedor_id');
                $table->string('nombre', 120)->nullable();
                $table->string('cargo', 100)->nullable();
                $table->string('telefono', 30)->nullable();
                $table->string('correo', 150)->nullable();
                $table->integer('orden')->default(0);
                $table->timestamps();

                $table->foreign('proveedor_id')
                      ->references('id')->on('proveedores')
                      ->onDelete('cascade');
                $table->index('proveedor_id');
            });

            // Migrar el contacto único existente (si lo hay) como primera fila.
            $proveedores = \Illuminate\Support\Facades\DB::table('proveedores')
                ->where(function ($q) {
                    $q->whereNotNull('contacto')->where('contacto', '<>', '')
                      ->orWhereNotNull('cargo_contacto')->where('cargo_contacto', '<>', '');
                })->get();

            foreach ($proveedores as $p) {
                \Illuminate\Support\Facades\DB::table('proveedor_contactos')->insert([
                    'proveedor_id' => $p->id,
                    'nombre'       => $p->contacto,
                    'cargo'        => $p->cargo_contacto,
                    'telefono'     => $p->telefono,
                    'correo'       => $p->email,
                    'orden'        => 0,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedor_contactos');
    }
};
