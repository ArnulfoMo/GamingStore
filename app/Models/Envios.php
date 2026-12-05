<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Envios extends Model
{
    protected $table = 'envios';

    protected $fillable = [
        'venta_id',
        'empresa_envio_id',
        'sucursal_id',
        'estado',
        'numero_seguimiento',
        'fecha_despacho',
        'fecha_entrega_estimada',
        'fecha_entrega',
        'observaciones',
    ];

    protected $casts = [
        'estado' => 'integer',
        'fecha_despacho' => 'datetime',
        'fecha_entrega_estimada' => 'datetime',
        'fecha_entrega' => 'datetime',
    ];

    public function empresaEnvio()
    {
        return $this->belongsTo(EmpresasEnvio::class, 'empresa_envio_id', 'id');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id', 'id');
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id', 'id');
    }
}