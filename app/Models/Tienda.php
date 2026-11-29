<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tienda extends Model
{
    protected $table = 'tiendas';

    protected $fillable = [
        'nombre_tienda', 
        'RTN', 
        'telefono', 
        'correo'
        ];

    public function sucursales()
    {
        return $this->hasMany(Sucursal::class);
    }
}