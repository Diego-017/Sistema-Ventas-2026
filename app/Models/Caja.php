<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    protected $table    = 'cajas';
    protected $fillable = ['nombre','usuario_id','sucursal', 'turno', 'monto_apertura','monto_cierre','total_ventas','total_gastos','estado','notas_apertura','notas_cierre','cerrada_at','abierta_at'];
    const UPDATED_AT    = null;
    const CREATED_AT    = 'abierta_at';

    public function usuario()     { return $this->belongsTo(Usuario::class, 'usuario_id'); }
    public function movimientos() { return $this->hasMany(Gasto::class,     'caja_id'); }
    public function ventas()      { return $this->hasMany(Venta::class,     'caja_id'); }
    public function cortes()      { return $this->hasMany(CorteCaja::class, 'caja_id'); }

    public static function abierta(): ?static
    {
        // Memoizar por petición GET para evitar repetir la misma consulta en layout/controlador.
        $request = app()->bound('request') ? request() : null;
        $memoKey = '_caja_abierta_cache';
        if ($request && $request->isMethod('GET') && $request->attributes->has($memoKey)) {
            return $request->attributes->get($memoKey);
        }

        $caja = static::where('estado','abierta')->latest('abierta_at')->first();

        if ($request && $request->isMethod('GET')) {
            $request->attributes->set($memoKey, $caja);
        }

        return $caja;
    }

    public function getBalanceEstimadoAttribute(): float
    {
        return $this->monto_apertura + $this->total_ventas - $this->total_gastos;
    }

    /** Código visible de caja, ej: "Caja Principal #01". */
    public function getCodigoAttribute(): string
    {
        $nombre = trim((string) $this->nombre) ?: 'Caja Principal';
        if (str_contains($nombre, '#')) {
            return $nombre;
        }
        return $nombre . ' #' . str_pad((string) $this->id, 2, '0', STR_PAD_LEFT);
    }

    /** Etiqueta completa del turno, ej: "Turno 1 · Matutino (06:00–14:00)". */
    public function getTurnoLabelAttribute(): string
    {
        $t = trim((string) $this->turno);
        return match ($t) {
            '', '1', 'Turno 1' => 'Turno 1 · Matutino (06:00–14:00)',
            '2', 'Turno 2'      => 'Turno 2 · Vespertino (14:00–22:00)',
            '3', 'Turno 3'      => 'Turno 3 · Nocturno (22:00–06:00)',
            'Mañana'            => 'Turno Mañana',
            'Tarde'             => 'Turno Tarde',
            'Completo'          => 'Turno Completo (08:00–18:00)',
            default             => $t,
        };
    }

    /** Etiqueta corta del turno, ej: "Turno 1 · Matutino". */
    public function getTurnoCortoAttribute(): string
    {
        return trim(preg_replace('/\s*\([^)]*\)\s*/', '', $this->turno_label));
    }
}
