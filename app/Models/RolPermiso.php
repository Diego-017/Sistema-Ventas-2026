<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolPermiso extends Model
{
    protected $table    = 'rol_permisos';
    protected $fillable = ['rol', 'permiso', 'activo'];
    protected $casts    = ['activo' => 'boolean'];
}
