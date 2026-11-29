<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    protected $table = 'inventario';
    public $timestamps = false;

    protected $fillable = [
        'sucursal_id', 
        'producto_variante_id', 
        'stock', 
        'stock_minimo', 
        'estanteria_id'
        ];

    public function sucursal() { return $this->belongsTo(Sucursal::class); }
    public function estanteria() { return $this->belongsTo(Estanteria::class); }
    public function productoVariante() { return $this->belongsTo(ProductoVarianteCompra::class, 'producto_variante_id'); }

    public function scopeBajoMinimo($q) { return $q->whereColumn('stock', '<=', 'stock_minimo'); }
}
