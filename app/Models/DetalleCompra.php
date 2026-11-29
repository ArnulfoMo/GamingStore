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
        'subtotal'
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class, 'compra_id');
    }

    public function productoVariante()
{
    return $this->belongsTo(
        ProductoVarianteCompra::class,
        'producto_variante_id'
    );
}
}