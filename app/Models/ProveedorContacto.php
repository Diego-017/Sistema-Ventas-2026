<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProveedorContacto extends Model
{
    protected $table    = 'proveedor_contactos';
    protected $fillable = ['proveedor_id', 'nombre', 'cargo', 'telefono', 'correo', 'orden'];

    public function proveedor() { return $this->belongsTo(Proveedor::class, 'proveedor_id'); }
}
