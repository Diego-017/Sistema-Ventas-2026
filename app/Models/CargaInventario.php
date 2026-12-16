<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CargaInventario extends Model
{
    protected $table    = 'cargas_inventario';
    protected $fillable = [
        'codigo', 'concepto', 'tipo', 'sucursal', 'total', 'estado', 'usuario_id',
    ];
    protected $casts = [
        'total' => 'decimal:2',
    ];

    public const TIPOS = [
        'inventario_inicial' => 'INVENTARIO INICIAL',
        'remision'           => 'REMISION',
        'traslado'           => 'TRASLADO',
    ];

    public function usuario() { return $this->belongsTo(Usuario::class, 'usuario_id'); }
    public function items()   { return $this->hasMany(CargaInventarioItem::class, 'carga_id'); }

    public function getTipoLabelAttribute(): string
    {
        return self::TIPOS[$this->tipo] ?? strtoupper((string) $this->tipo);
    }
}
