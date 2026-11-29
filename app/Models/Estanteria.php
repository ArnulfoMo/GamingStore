<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estanteria extends Model
{
    protected $table = 'estanterias';
    public $timestamps = false;

    protected $fillable = [
        'sucursal_id', 
        'codigo', 
        'pasillo', 
        'estante', 
        'nivel', 
        'descripcion', 
        'activo'
        ];

    public function sucursal() { return $this->belongsTo(Sucursal::class); }
    public function inventario() { return $this->hasMany(Inventario::class); }
}