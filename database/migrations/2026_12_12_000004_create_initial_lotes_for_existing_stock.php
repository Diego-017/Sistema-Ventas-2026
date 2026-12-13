<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Los productos ya tienen stock, pero no existen registros en "lotes"
 * (hasta ahora solo se creaban al comprar indicando lote/vencimiento).
 * Para que "Consultar Stock por Lote" y "Vencimientos" reflejen el
 * inventario real, se crea un lote inicial por cada producto con
 * existencia y sin lotes. No se modifica ningún dato existente.
 */
return new class extends Migration {
    public function up(): void
    {
        $productos = DB::table('productos')
            ->where('activo', 1)
            ->where('stock', '>', 0)
            ->get();

        foreach ($productos as $p) {
            $tieneLotes = DB::table('lotes')->where('producto_id', $p->id)->exists();
            if ($tieneLotes) continue;

            DB::table('lotes')->insert([
                'producto_id'       => $p->id,
                'compra_id'         => null,
                'numero_lote'       => 'LOTE-INICIAL-' . $p->id,
                'cantidad_inicial'  => (int) $p->stock,
                'cantidad_actual'   => (int) $p->stock,
                'costo_unitario'    => $p->precio_compra,
                'fecha_vencimiento' => null,
                'created_at'        => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('lotes')
            ->whereNull('compra_id')
            ->where('numero_lote', 'like', 'LOTE-INICIAL-%')
            ->delete();
    }
};
