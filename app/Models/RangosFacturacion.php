<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RangosFacturacion extends Model
{
    protected $table = 'rangos_facturacion';

    protected $fillable = [
        'tienda_id',
        'cai',
        'rango_inicial',
        'rango_final',
        'ultimo_correlativo',
        'fecha_limite',
        'activo',
    ];

    protected $casts = [
        'fecha_limite' => 'date',
        'activo' => 'boolean',
    ];

    public function tienda()
    {
        return $this->belongsTo(Tienda::class, 'tienda_id');
    }
}
