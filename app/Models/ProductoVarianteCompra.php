<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductoVarianteCompra extends Model
{
    protected $table = 'producto_variantes';

    public $timestamps = false;

    public function producto()
    {
        return $this->belongsTo(Productos::class, 'producto_id');
    }

    public function detallesCompra()
    {
        return $this->hasMany(DetalleCompra::class, 'producto_variante_id');
    }

    public function inventarios()
    {
        return $this->hasMany(Inventario::class, 'producto_variante_id');
    }

    public function plataforma()
    {
    return $this->belongsTo(Plataforma::class, 'plataforma_id');
    }
}
