<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    protected $table = 'detalle_ventas';
    public $timestamps = false;

    protected $fillable = [
        'venta_id', 
        'producto_variante_id', 
        'nombre_producto', 
        'sku', 
        'cantidad',
        'precio_unitario', 
        'descuento', 
        'tasa_isv', 
        'subtotal', 
        'costo_unitario',
    ];

    public function venta()    
    { 
        return $this->belongsTo(Venta::class, 'venta_id'); 
    }

    public function variante() 
    { 
        return $this->belongsTo(Producto_variantes::class, 'producto_variante_id'); 
    }
}
