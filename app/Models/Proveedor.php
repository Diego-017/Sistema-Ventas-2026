<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table    = 'proveedores';
    protected $fillable = [
        'nombre','razon_social','contacto','cargo_contacto','telefono','telefono_secundario','email','direccion',
        'departamento','municipio','giro',
        'tipo_documento','nit','nrc','dui',
        'dias_credito','limite_credito','banco_nombre','numero_cuenta','sitio_web','notas',
        'aplica_percepcion','aplica_retencion_renta','activo',
    ];
    protected $casts = [
        'aplica_percepcion'       => 'boolean',
        'aplica_retencion_renta'  => 'boolean',
        'activo'                  => 'boolean',
    ];
    public $timestamps  = true;

    public function productos()  { return $this->hasMany(Producto::class, 'proveedor_id'); }
    public function compras()    { return $this->hasMany(Compra::class,   'proveedor_id'); }
    public function contactos()  { return $this->hasMany(ProveedorContacto::class, 'proveedor_id')->orderBy('orden')->orderBy('id'); }
}
