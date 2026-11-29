<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto_variantes extends Model
{
    public $timestamps = false;
    protected $table = 'producto_variantes';
    protected $fillable = ['producto_id', 'plataforma_id', 'edicion_id', 'sku', 'codigo_barras', 'nombre_variante', 'formato', 'precio', 'fecha_disponibilidad', 'activo'];

    public function productos()
    {
        return $this->belongsTo(Productos::class, 'producto_id');
    }

    public function plataformas()
    {
        return $this->belongsTo(Plataformas::class, 'plataforma_id');
    }

    public function ediciones()
    {
        return $this->belongsTo(Ediciones::class, 'edicion_id');
    }

    public function promociones()
    {
        return $this->belongsToMany(Promociones::class, 'promocion_productos', 'producto_variante_id', 'promocion_id');
    }
}