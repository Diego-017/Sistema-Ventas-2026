<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CargaInventario extends Model
{
    protected $table    = 'cargas_inventario';
    protected $fillable = [
        'codigo', 'concepto', 'tipo', 'doc_respaldo', 'fecha', 'sucursal',
        'observaciones', 'total', 'unidades', 'estado', 'usuario_id',
    ];
    protected $casts = [
        'total'    => 'decimal:2',
        'unidades' => 'integer',
        'fecha'    => 'date',
    ];

    public const TIPOS = [
        'inventario_inicial' => 'Inventario Inicial',
        'remision'           => 'Remisión / Consignación',
        'traslado'           => 'Traslado',
    ];

    public const TIPOS_CORTOS = [
        'inventario_inicial' => 'Inv. Inicial',
        'remision'           => 'Remisión',
        'traslado'           => 'Traslado',
    ];

    public const ESTADOS = [
        'completada' => 'Aplicada al Stock',
        'borrador'   => 'Borrador',
        'anulada'    => 'Anulada',
    ];

    public function usuario() { return $this->belongsTo(Usuario::class, 'usuario_id'); }
    public function items()   { return $this->hasMany(CargaInventarioItem::class, 'carga_id'); }

    public function getTipoLabelAttribute(): string
    {
        return self::TIPOS[$this->tipo] ?? ucfirst(str_replace('_', ' ', (string) $this->tipo));
    }

    public function getTipoCortoAttribute(): string
    {
        return self::TIPOS_CORTOS[$this->tipo] ?? strtoupper((string) $this->tipo);
    }

    public function getEstadoLabelAttribute(): string
    {
        if ($this->estado === 'completada') return 'Aplicada al Stock';
        if ($this->estado === 'borrador')   return 'Borrador';
        if ($this->estado === 'anulada')    return 'Anulada';
        return ucfirst((string) $this->estado);
    }

    /** Fecha de la carga + hora de registro, p. ej. "2026-12-16 · 09:15". */
    public function getFechaHoraAttribute(): string
    {
        $fecha = $this->fecha ? $this->fecha->format('Y-m-d') : ($this->created_at ? $this->created_at->format('Y-m-d') : '');
        $hora  = $this->created_at ? $this->created_at->format('H:i') : '';
        return trim($fecha . ($hora !== '' ? ' · ' . $hora : ''));
    }

    /** Total de unidades reales cargadas (cantidad x factor de presentación). */
    public function getUnidadesTotalesAttribute(): int
    {
        if ((int) $this->unidades > 0) {
            return (int) $this->unidades;
        }
        return (int) $this->items->sum(fn ($it) => method_exists($it, 'getUnidadesRealesAttribute')
            ? $it->unidades_reales
            : ((int) $it->cantidad * (float) ($it->factor ?: 1)));
    }

    public static function siguienteCodigo(): string
    {
        $numeros = static::query()
            ->where('codigo', 'like', 'CRG-%')
            ->pluck('codigo')
            ->map(fn ($codigo) => (int) preg_replace('/\D+/', '', (string) $codigo));
        $siguiente = ((int) $numeros->max()) + 1;

        do {
            $codigo = 'CRG-' . str_pad((string) $siguiente, 4, '0', STR_PAD_LEFT);
            $siguiente++;
        } while (static::where('codigo', $codigo)->exists());

        return $codigo;
    }
}
