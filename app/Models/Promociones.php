<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promociones extends Model
{
    public $timestamps = false;
    protected $table = 'promociones';
    protected $fillable = ['nombre', 'descripcion', 'tipo_descuento', 'valor_descuento', 'fecha_inicio', 'fecha_fin', 'activo'];
    protected $casts = ['fecha_inicio' => 'datetime', 'fecha_fin' => 'datetime', 'valor_descuento' => 'decimal:2'];

    public function variantes()
    {
        return $this->belongsToMany(Producto_variantes::class, 'promocion_productos', 'promocion_id', 'producto_variante_id');
    }
}
