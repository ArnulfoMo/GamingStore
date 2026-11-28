<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    protected $table = 'sucursales';
    public $timestamps = false;

    protected $fillable = [
        'tienda_id', 
        'direccion_id', 
        'nombre', 
        'telefono', 
        'activo'];

    public function tienda() { return $this->belongsTo(Tienda::class); }
    public function direccion() { return $this->belongsTo(Direccion::class); }
    public function estanterias() { return $this->hasMany(Estanteria::class); }
    public function empleados() { return $this->hasMany(Empleado::class); }
    public function inventario() { return $this->hasMany(Inventario::class); }
    public function compras() { return $this->hasMany(Compra::class); }
}