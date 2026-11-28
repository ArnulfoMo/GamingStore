<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $table = 'empleados';
    public $timestamps = false;

    protected $fillable = [
        'user_id', 
        'sucursal_id', 
        'identidad',
        'primer_nombre', 
        'segundo_nombre', 
        'primer_apellido', 
        'segund_apellido',
        'cargo', 
        'salario',
    ];

    protected function casts(): array
    {
        return ['salario' => 'decimal:2'];
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->primer_nombre, $this->segundo_nombre,
            $this->primer_apellido, $this->segund_apellido,
        ])));
    }

    public function user() { return $this->belongsTo(User::class); }
    public function sucursal() { return $this->belongsTo(Sucursal::class); }
    public function compras() { return $this->hasMany(Compra::class); }
}