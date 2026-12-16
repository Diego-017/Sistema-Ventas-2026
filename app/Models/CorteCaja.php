<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CorteCaja extends Model
{
    protected $table    = 'cortes_caja';
    protected $fillable = [
        'caja_id','usuario_id', 'sucursal', 'turno', 'tipo_corte', 'folio',
        'efectivo_esperado','efectivo_contado', 'diferencia',
        'ventas_efectivo','ventas_tarjeta','ventas_transferencia','ventas_credito',
        'fondo_inicial','entradas_caja','retiros_caja','total_ventas','subtotal','iva',
        'total_documentos','otros_pagos','denominaciones','notas'
    ];
    const UPDATED_AT = null;

    public function caja()    { return $this->belongsTo(Caja::class,    'caja_id'); }
    public function usuario() { return $this->belongsTo(Usuario::class, 'usuario_id'); }

    public function getDenominacionesArrayAttribute(): array
    {
        return $this->denominaciones ? (json_decode($this->denominaciones, true) ?: []) : [];
    }

    /** Tipo normalizado: caja | x | z */
    public function getTipoNormalizadoAttribute(): string
    {
        $tipo = strtolower((string) ($this->tipo_corte ?: ''));
        if (in_array($tipo, ['x', 'z', 'caja'], true)) {
            return $tipo;
        }
        return 'z';
    }

    public function getTipoLabelAttribute(): string
    {
        return match ($this->tipo_normalizado) {
            'x'    => 'Corte X',
            'z'    => 'Corte Z',
            default=> 'Corte Caja',
        };
    }

    public function getPrefijoFolioAttribute(): string
    {
        return match ($this->tipo_normalizado) {
            'x'    => 'CTX',
            'z'    => 'CTZ',
            default=> 'CTC',
        };
    }

    public function getFolioFormateadoAttribute(): string
    {
        if (!empty($this->folio)) {
            return $this->folio;
        }
        return $this->prefijo_folio . '-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}
