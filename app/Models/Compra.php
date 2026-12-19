<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table    = 'compras';
    protected $fillable = [
        'codigo', 'concepto', 'tipo_documento', 'modo_documento', 'numero_documento', 'codigo_generacion',
        'fecha_documento', 'fecha_ingreso', 'condicion_pago', 'orden_compra', 'recibe_bodega', 'bodega',
        'sumas', 'iva', 'percepcion', 'retencion',
        'proveedor_id', 'usuario_id', 'total', 'total_factura', 'estado', 'notas', 'adjunto',
    ];
    protected $casts = [
        'fecha_ingreso' => 'date',
        'total_factura' => 'float',
    ];
    const UPDATED_AT    = null;

    public function proveedor() { return $this->belongsTo(Proveedor::class, 'proveedor_id'); }
    public function usuario()   { return $this->belongsTo(Usuario::class,   'usuario_id'); }
    public function items()     { return $this->hasMany(CompraItem::class,   'compra_id'); }
}
