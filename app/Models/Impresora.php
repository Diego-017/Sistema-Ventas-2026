<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Impresora extends Model
{
    protected $table    = 'impresoras';
    protected $fillable = ['nombre','tipo','conexion','ancho_papel','activa','predeterminada','configuracion'];

    protected $casts = [
        'activa'         => 'boolean',
        'predeterminada' => 'boolean',
        'ancho_papel'    => 'integer',
    ];

    public static function predeterminada(): ?static
    {
        return static::where('activa', 1)->where('predeterminada', 1)->first()
            ?? static::where('activa', 1)->first();
    }

    public function config(string $key, mixed $default = null): mixed
    {
        $cfg = $this->configuracion;
        if (is_string($cfg) && $cfg !== '') {
            $decoded = json_decode($cfg, true);
            $cfg = is_array($decoded) ? $decoded : [];
        } elseif (!is_array($cfg)) {
            $cfg = [];
        }
        return $cfg[$key] ?? $default;
    }
}
