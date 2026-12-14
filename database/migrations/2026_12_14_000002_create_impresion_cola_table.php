<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('impresion_cola')) {
            return;
        }

        Schema::create('impresion_cola', function (Blueprint $table) {
            $table->id();
            $table->string('documento', 60);
            $table->string('referencia', 120)->nullable();
            $table->unsignedBigInteger('venta_id')->nullable();
            $table->unsignedBigInteger('impresora_id')->nullable();
            $table->string('impresora_nombre', 100)->nullable();
            $table->string('estado', 20)->default('impreso');
            $table->string('detalle', 255)->nullable();
            $table->timestamps();

            $table->index('estado');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impresion_cola');
    }
};
