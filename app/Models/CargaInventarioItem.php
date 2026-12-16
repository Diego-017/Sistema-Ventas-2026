<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CargaInventarioItem extends Model
{
    protected $table    = 'carga_inventario_items';
    protected $fillable = [
        'carga_id', 'producto_id', 'nombre_producto', 'cantidad', 'presentacion',
        'costo', 'costo_iva', 'subtotal', 'precio_venta', 'lote', 'vencimiento',
    ];
    protected $casts = [
        'vencimiento' => 'date',
    ];

    public function producto() { return $this->belongsTo(Producto::class, 'producto_id'); }
    public function carga()    { return $this->belongsTo(CargaInventario::class, 'carga_id'); }
}
