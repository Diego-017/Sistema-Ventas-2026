<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CompraItem extends Model
{
    protected $table    = 'compra_items';
    protected $fillable = [
        'compra_id', 'producto_id', 'nombre_producto', 'cantidad', 'presentacion',
        'precio_unitario', 'costo_iva', 'margen', 'precio_venta', 'subtotal',
        'lote', 'vencimiento', 'verificado'
    ];
    protected $casts = [
        'verificado' => 'boolean',
    ];
    public $timestamps  = false;
    public function producto() { return $this->belongsTo(Producto::class, 'producto_id'); }
}
