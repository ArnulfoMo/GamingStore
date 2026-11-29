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
}