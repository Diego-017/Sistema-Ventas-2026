<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RutaParada extends Model
{
    protected $table    = 'ruta_paradas';
    protected $fillable = [
        'ruta_id', 'cliente_id', 'nombre_cliente', 'direccion', 'telefono',
        'nota', 'monto_esperado', 'monto_cobrado', 'estado', 'orden',
    ];
    protected $casts = [
        'monto_esperado' => 'decimal:2',
        'monto_cobrado'  => 'decimal:2',
        'orden'          => 'integer',
    ];

    public const ESTADOS = [
        'pendiente'    => 'Pendiente',
        'entregado'    => 'Entregado',
        'cobrado'      => 'Cobrado',
        'reprogramado' => 'Reprogramar',
    ];

    public function ruta()    { return $this->belongsTo(Ruta::class, 'ruta_id'); }
    public function cliente() { return $this->belongsTo(Cliente::class, 'cliente_id'); }

    public function getEstadoLabelAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? ucfirst((string) $this->estado);
    }
}
