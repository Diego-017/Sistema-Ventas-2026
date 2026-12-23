<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CargaInventarioItem extends Model
{
    protected $table    = 'carga_inventario_items';
    protected $fillable = [
        'carga_id', 'producto_id', 'nombre_producto', 'cantidad', 'factor',
        'unidades', 'presentacion', 'costo', 'costo_iva', 'subtotal', 'precio_venta',
        'lote', 'vencimiento',
    ];
    protected $hidden = ['sku'];
    protected $casts = [
        'vencimiento'   => 'date',
        'cantidad'      => 'integer',
        'factor'        => 'float',
        'unidades'      => 'integer',
        'costo'         => 'float',
        'costo_iva'     => 'float',
        'subtotal'      => 'float',
        'precio_venta'  => 'float',
    ];

    public function producto() { return $this->belongsTo(Producto::class, 'producto_id'); }
    public function carga()    { return $this->belongsTo(CargaInventario::class, 'carga_id'); }

    /** Unidades reales que ingresan al stock (cantidad de presentaciones x factor). */
    public function getUnidadesRealesAttribute(): int
    {
        if ((int) $this->unidades > 0) {
            return (int) $this->unidades;
        }
        $factor = (float) ($this->factor ?: 1);
        return (int) round((int) $this->cantidad * max(1, $factor));
    }
}
