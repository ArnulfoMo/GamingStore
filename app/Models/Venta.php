<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';
    public $timestamps = false; 

    protected $fillable=[
        'usuario_id',
        'empleado_id',
        'sucursal_id', 
        'direccion_id', 
        'numero_orden', 
        'fecha',
        'tipo_entrega', 
        'subtotal', 
        'descuento', 
        'tasa_isv', 
        'ISV',
        'costo_envio', 
        'total', 
        'estado',
    ];

    protected $casts = ['fecha' => 'datetime'];

    public const ESTADOS = [
    1 => 'Pendiente',
    2 => 'Pagada',
    3 => 'En proceso',
    4 => 'Completada',
    5 => 'Cancelada',
    6 => 'Reembolsada',
    ];

    public const TRANSICIONES = [
        1 => [2, 5],
        2 => [3, 5, 6],
        3 => [4, 5, 6],
        4 => [6],
        5 => [],
        6 => [],
    ];

    public const ENTREGAS = [
        1 => 'Envío a domicilio',
        2 => 'Retiro en sucursal',
        3 => 'Entrega digital',
    ];

    public function etiquetaEstado(): string
    {
        return self::ESTADOS[(int) $this->estado] ?? 'Desconocido';
    }

    public function colorEstado(): string
    {
        return match ((int) $this->estado) {
            1 => 'warning',
            2 => 'success',
            3 => 'info',
            4 => 'primary',
            5 => 'danger',
            default => 'secondary',
        };
    }

    public function etiquetaEntrega(): string
    {
        return self::ENTREGAS[(int) $this->tipo_entrega] ?? '—';
    }

    public function transicionesPermitidas(): array
    {
        return self::TRANSICIONES[(int) $this->estado] ?? [];
    }

    public function usuario()   
    { 
        return $this->belongsTo(User::class, 'usuario_id'); 
    }

    public function direccion() 
    { 
        return $this->belongsTo(Direccion::class, 'direccion_id'); 
    }

    public function empleado() 
    { 
       return $this->belongsTo(Empleado::class, 'empleado_id'); 
    }

<<<<<<< HEAD
    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }
=======
     public function empleado() 
     { 
       return $this->belongsTo(Empleado::class, 'empleado_id'); 
     }

     public function sucursal()
     {
         return $this->belongsTo(Sucursal::class, 'sucursal_id');
     }
>>>>>>> origin/main


    public function detalles()  
    { 
        return $this->hasMany(DetalleVenta::class, 'venta_id'); 
    }

    public function pagos()     
    { 
        return $this->hasMany(Pago::class, 'venta_id'); 
    }

}
