<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodoPago extends Model
{
    protected $table = 'metodos_pago';
    protected $fillable = [
        'nombre', 
        'descripcion', 
        'estado'
    ];

     public function pagos()
    {
        return $this->hasMany(Pago::class, 'metodo_pago_id');
    }

     public function scopeHabilitados($query)
    {
        return $query->where('estado', 1);
    }
}
