<?php
namespace App\Models;
use App\Models\Caja;
use App\Support\Permisos;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table    = 'usuarios';
    protected $fillable = [
        'nombre', 'email', 'password', 'rol', 'activo', 'telefono', 'cargo',
        'sucursal', 'direccion', 'notas',
        'pin_hash', 'pin_longitud', 'codigo_acceso', 'tope_descuento', 'caja', 'turno',
        'permisos', 'ultima_conexion', 'ultima_ip',
    ];
    protected $hidden   = ['password', 'pin_hash', 'codigo_acceso'];

    protected $casts = [
        'activo'          => 'boolean',
        'permisos'        => 'array',
        'tope_descuento'  => 'float',
        'ultima_conexion' => 'datetime',
        'pin_longitud'    => 'integer',
    ];

    public function isAdmin(): bool { return $this->rol === 'admin'; }
    public function ventas() { return $this->hasMany(Venta::class, 'usuario_id'); }
    public function getNameAttribute(): string { return $this->nombre ?? ''; }

    public function tienePin(): bool
    {
        return !empty($this->pin_hash) && (int) $this->pin_longitud > 0;
    }

    public function pinDigitos(): int
    {
        return (int) ($this->pin_longitud ?: 0);
    }

    public function tieneCodigo(): bool
    {
        return filled($this->codigo_acceso);
    }

    public function permisosEfectivos(): array
    {
        return Permisos::deUsuario($this);
    }

    public function totalPermisos(): int
    {
        return count($this->permisosEfectivos());
    }

    public function tienePermiso(string $permiso): bool
    {
        if ($this->rol === 'admin') {
            return true;
        }

        return in_array($permiso, $this->permisosEfectivos(), true);
    }

    public function tieneAlgunPermiso(array $permisos): bool
    {
        foreach ($permisos as $permiso) {
            if ($this->tienePermiso((string) $permiso)) {
                return true;
            }
        }
        return false;
    }

    /** Iniciales para el avatar del directorio (máximo dos letras). */
    public function iniciales(): string
    {
        $partes = preg_split('/\s+/', trim((string) $this->nombre)) ?: [];
        $partes = array_values(array_filter($partes));

        if (count($partes) >= 2) {
            return mb_strtoupper(mb_substr($partes[0], 0, 1) . mb_substr($partes[1], 0, 1));
        }

        return mb_strtoupper(mb_substr((string) ($partes[0] ?? 'U'), 0, 2));
    }

    public function etiquetaRol(): string
    {
        return Permisos::etiquetaRol((string) $this->rol);
    }

    /** Caja habitual formateada como "Caja Principal #01". */
    public function etiquetaCaja(): string
    {
        if (blank($this->caja)) {
            return '—';
        }

        $caja = is_numeric($this->caja) ? Caja::find((int) $this->caja) : null;

        if (!$caja) {
            return (string) $this->caja;
        }

        return trim($caja->nombre) . ' #' . str_pad((string) $caja->id, 2, '0', STR_PAD_LEFT);
    }

    public function etiquetaSucursal(): string
    {
        return filled($this->sucursal) ? (string) $this->sucursal : 'Apex Technology · Matriz';
    }
}
