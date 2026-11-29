<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Videojuegos extends Model
{
    public $timestamps = false;
    protected $table = 'videojuegos';
    protected $fillable = ['nombre', 'descripcion', 'portada', 'imagenes', 'trailer', 'requisitos_tecnicos', 'fecha_lanzamiento', 'es_preventa', 'clasificacion_esrb_id', 'activo'];

    public function generos()
    {
        return $this->belongsToMany(Generos::class, 'videojuego_genero', 'videojuego_id', 'genero_id');
    }

    public function plataformas()
    {
        return $this->belongsToMany(Plataformas::class, 'videojuego_plataforma', 'videojuego_id', 'plataforma_id');
    }

    public function desarrolladores()
    {
        return $this->belongsToMany(Desarrolladores::class, 'videojuego_desarrollador', 'videojuego_id', 'desarrollador_id');
    }
}