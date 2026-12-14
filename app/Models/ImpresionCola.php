<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImpresionCola extends Model
{
    protected $table = 'impresion_cola';

    protected $fillable = [
        'documento',
        'referencia',
        'venta_id',
        'impresora_id',
        'impresora_nombre',
        'estado',
        'detalle',
    ];

    public function impresora()
    {
        return $this->belongsTo(Impresora::class, 'impresora_id');
    }

    /** Registra un trabajo de impresión y conserva solo los últimos 200. */
    public static function registrar(array $data): self
    {
        $entrada = self::create($data);

        $sobrantes = self::orderByDesc('id')->skip(200)->take(50)->pluck('id');
        if ($sobrantes->isNotEmpty()) {
            self::whereIn('id', $sobrantes)->delete();
        }

        return $entrada;
    }
}
