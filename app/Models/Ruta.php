<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Ruta extends Model
{
    protected $table    = 'rutas';
    protected $fillable = ['nombre', 'descripcion', 'activo'];
    protected $casts    = ['activo' => 'boolean'];

    public function getClientesCountAttribute(): int
    {
        return Cliente::where('ruta', $this->nombre)->count();
    }
}
