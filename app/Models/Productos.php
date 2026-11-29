<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Productos extends Model
{
    public $timestamps = false;
    protected $table = 'productos';
    protected $fillable = ['categoria_id', 'videojuego_id', 'nombre', 'descripcion', 'imagen', 'activo'];

    public function categorias()
    {
        return $this->belongsTo(Categorias::class, 'categoria_id');
    }

    public function videojuegos()
    {
        return $this->belongsTo(Videojuegos::class, 'videojuego_id');
    }

    public function variantes()
    {
        return $this->hasMany(Producto_variantes::class, 'producto_id');
    }
}