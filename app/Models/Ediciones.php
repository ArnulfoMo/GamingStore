<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ediciones extends Model
{
    public $timestamps = false;
    protected $table = 'ediciones';
    protected $fillable = ['videojuego_id', 'nombre', 'descripcion'];

    public function videojuegos()
    {
        return $this->belongsTo(Videojuegos::class, 'videojuego_id');
    }

    public function variantes()
    {
        return $this->hasMany(Producto_variantes::class, 'edicion_id');
    }
}