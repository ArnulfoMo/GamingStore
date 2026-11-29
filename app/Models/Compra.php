<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    public const PENDIENTE = 1;   // Compra registrada
    public const CONFIRMADA = 2;  // Compra aprobada o confirmada
    public const RECIBIDA = 3;    // Productos recibidos en la sucursal
    public const CANCELADA = 4;   // Compra anulada
    public const DEVUELTA = 5;    // Mercadería devuelta al proveedor

    // Qué cambios de estado están permitidos
    public const TRANSICIONES = [
        self::PENDIENTE  => [self::CONFIRMADA, self::CANCELADA],
        self::CONFIRMADA => [self::RECIBIDA, self::CANCELADA],
        self::RECIBIDA   => [self::DEVUELTA],
        self::CANCELADA  => [],
        self::DEVUELTA   => [],
    ];

    protected $table = 'compras';

    protected $fillable = [
        'proveedor_id', 
        'sucursal_id', 
        'empleado_id', 
        'fecha',
        'subtotal', 
        'impuesto', 
        'total', 
        'estado', 
        'observaciones',
    ];

    protected function casts(): array
    {
        return ['fecha' => 'datetime'];
    }

    public function puedePasarA(int $nuevo): bool
    {
        return in_array($nuevo, self::TRANSICIONES[$this->estado] ?? [], true);
    }

    public static function etiquetaEstado(int $estado): string
    {
        return match ($estado) {
            self::PENDIENTE => 'Pendiente',
            self::CONFIRMADA => 'Confirmada',
            self::RECIBIDA => 'Recibida',
            self::CANCELADA => 'Cancelada',
            self::DEVUELTA => 'Devuelta',
            default => 'Desconocido',
        };
    }

    public function proveedor() { return $this->belongsTo(Proveedor::class, 'proveedor_id'); }
    public function sucursal() { return $this->belongsTo(Sucursal::class, 'sucursal_id'); }
    public function empleado() { return $this->belongsTo(Empleado::class, 'empleado_id'); }
    public function detalles() { return $this->hasMany(DetalleCompra::class, 'compra_id'); }
}
