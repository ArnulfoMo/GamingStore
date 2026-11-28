<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleCompra extends Model
{
    protected $table = 'detalle_compras';
    public $timestamps = false;

    protected $fillable = [
        'compra_id', 
        'producto_variante_id', 
        'cantidad', 
        'costo_unitario', 
        'subtotal'];

    public function compra() { return $this->belongsTo(Compra::class); }
    public function productoVariante() { return $this->belongsTo(ProductoVariante::class); }
}