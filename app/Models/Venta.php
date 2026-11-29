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

    public function usuario()   
    { 
        return $this->belongsTo(User::class, 'usuario_id'); 
    }

    public function direccion() 
    { 
        return $this->belongsTo(Direccion::class, 'direccion_id'); 
    }

    //PENDIENTEEEEE: descomentar las funciones de sucursal y empleado cuando ya existan los modelos

    // public function empleado() 
    // { 
    //   return $this->belongsTo(Empleado::class, 'empleado_id'); 
    //}

    // public function sucursal()
    // {
    //     return $this->belongsTo(Sucursal::class, 'sucursal_id');
    // }


    public function detalles()  
    { 
        return $this->hasMany(DetalleVenta::class, 'venta_id'); 
    }

    public function pagos()     
    { 
        return $this->hasMany(Pago::class, 'venta_id'); 
    }

}
