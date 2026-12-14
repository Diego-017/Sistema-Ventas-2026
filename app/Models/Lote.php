<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Lote extends Model
{
    protected $table    = 'lotes';
    protected $fillable = [
        'producto_id', 'compra_id', 'numero_lote', 'bodega',
        'cantidad_inicial', 'cantidad_actual', 'costo_unitario',
        'fecha_vencimiento', 'promocion_activa', 'promocion_descuento',
        'promocion_hasta', 'retirado_at',
    ];
    const UPDATED_AT    = null;
    protected $casts    = [
        'fecha_vencimiento'   => 'date',
        'promocion_hasta'     => 'date',
        'promocion_activa'    => 'boolean',
        'promocion_descuento' => 'float',
        'retirado_at'         => 'datetime',
    ];

    public function producto() { return $this->belongsTo(Producto::class, 'producto_id'); }
    public function compra()   { return $this->belongsTo(Compra::class,   'compra_id'); }

    /** Días restantes hasta el vencimiento (negativo si ya venció). */
    public function getDiasRestantesAttribute(): ?int
    {
        if (!$this->fecha_vencimiento) return null;

        return (int) today()->startOfDay()->diffInDays(
            $this->fecha_vencimiento->copy()->startOfDay(),
            false
        );
    }

    /** Estado calculado del lote según su fecha de caducidad. */
    public function getEstadoVencimientoAttribute(): string
    {
        if ($this->retirado_at) return 'retirado';
        if (!$this->fecha_vencimiento) return 'sin_fecha';

        $dias = $this->dias_restantes;
        if ($dias < 0)  return 'vencido';
        if ($dias <= 30) return 'por_vencer';
        return 'vigente';
    }

    /** Valor del inventario inmovilizado en el lote. */
    public function getValorLoteAttribute(): float
    {
        return round((int) $this->cantidad_actual * (float) $this->costo_unitario, 2);
    }

    /** Precio de venta con el descuento promocional aplicado. */
    public function getPrecioPromocionAttribute(): ?float
    {
        $base = (float) ($this->producto->precio_venta ?? 0);
        if (!$this->promocion_activa || !$this->promocion_descuento) return null;

        return round($base * (1 - ((float) $this->promocion_descuento / 100)), 2);
    }
}
