<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table = 'pagos';
    public $timestamp = false;

    //Códigos de estado del diccionario
    const PENDIENTE   = 1;
    const APROBADO    = 2;
    const RECHAZADO   = 3;
    const REEMBOLSADO = 4;
    const CANCELADO   = 5;

    protected $fillable = [
        'venta_id', 
        'metodo_pago_id', 
        'monto', 'estado',
        'referencia_transaccion', 
        'fecha_pago',
    ];

    protected $casts = [
        'monto'      => 'decimal:2',
        'fecha_pago' => 'datetime',
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    public function metodoPago()
    {
        return $this->belongsTo(MetodoPago::class, 'metodo_pago_id');
    }
}
