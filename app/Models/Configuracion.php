<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table    = 'configuracion';
    protected $fillable = ['clave','valor'];
    public $timestamps  = false;
    const UPDATED_AT    = 'updated_at';

    /** Caché en memoria por petición para no repetir consultas de configuración. */
    protected static ?array $cache = null;

    protected static function cargarCache(): array
    {
        if (static::$cache === null) {
            static::$cache = static::query()->pluck('valor', 'clave')->toArray();
        }
        return static::$cache;
    }

    public static function get(string $clave, mixed $default = null): mixed
    {
        $cache = static::cargarCache();
        return array_key_exists($clave, $cache) ? $cache[$clave] : $default;
    }

    public static function set(string $clave, mixed $valor): void
    {
        static::updateOrCreate(['clave' => $clave], ['valor' => $valor]);
        if (static::$cache === null) {
            static::cargarCache();
        }
        static::$cache[$clave] = $valor;
    }

    public static function all_config(): array
    {
        return static::cargarCache();
    }
}
