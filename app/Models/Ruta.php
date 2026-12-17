<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruta extends Model
{
    protected $table    = 'rutas';
    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'sucursal', 'zona', 'estado',
        'usuario_id', 'vehiculo', 'placa', 'hora_salida', 'dias',
        'meta_estimada', 'activo', 'liquidada_at',
    ];
    protected $casts = [
        'activo'        => 'boolean',
        'dias'          => 'array',
        'meta_estimada' => 'decimal:2',
        'liquidada_at'  => 'datetime',
    ];

    public const ESTADOS = [
        'activa'    => 'Activa',
        'en_ruta'   => 'En Ruta',
        'liquidada' => 'Liquidada',
        'pausada'   => 'Pausada',
    ];

    public const DIAS = ['L', 'M', 'X', 'J', 'V', 'S', 'D'];

    public function usuario() { return $this->belongsTo(Usuario::class, 'usuario_id'); }

    public function paradas()
    {
        return $this->hasMany(RutaParada::class, 'ruta_id')->orderBy('orden')->orderBy('id');
    }

    public function getTotalEsperadoAttribute(): float
    {
        return round((float) $this->paradas->sum('monto_esperado'), 2);
    }

    public function getTotalCobradoAttribute(): float
    {
        return round((float) $this->paradas->sum('monto_cobrado'), 2);
    }

    public function getParadasCountAttribute(): int
    {
        return $this->paradas->count();
    }

    public function getParadasPendientesAttribute(): int
    {
        return $this->paradas->whereIn('estado', ['pendiente', 'reprogramado'])->count();
    }

    public function getParadasCobradasAttribute(): int
    {
        return $this->paradas->where('estado', 'cobrado')->count();
    }

    public function getClientesCountAttribute(): int
    {
        return $this->paradas->pluck('cliente_id')->filter()->unique()->count();
    }

    public function getEstadoLabelAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? ucfirst((string) $this->estado);
    }

    public function getDiasArrayAttribute(): array
    {
        $dias = $this->dias;
        return is_array($dias) ? $dias : [];
    }

    public static function siguienteCodigo(): string
    {
        $numeros = static::query()
            ->where('codigo', 'like', 'RUT-%')
            ->pluck('codigo')
            ->map(function ($codigo) {
                return (int) preg_replace('/\D+/', '', (string) $codigo);
            });
        $siguiente = ((int) $numeros->max()) + 1;

        do {
            $codigo = 'RUT-' . str_pad((string) $siguiente, 2, '0', STR_PAD_LEFT);
            $siguiente++;
        } while (static::where('codigo', $codigo)->exists());

        return $codigo;
    }
}
