<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class ClaveDigital extends Model
{
    public const DISPONIBLE = 1;   // Clave habilitada para la venta
    public const VENDIDA = 2;      // Clave asignada a una compra
    public const INVALIDADA = 3;   // Clave deshabilitada

    protected $table = 'claves_digitales';

    // La tabla solo tiene created_at, no updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'producto_variante_id', 
        'sucursal_id', 
        'venta_detalle_id',
        'codigo_encriptado', 
        'codigo_hash', 
        'estado',
        'fecha_venta', 
        'revelada_at',
    ];

    // Nunca se serializa: evita exponer claves al devolver JSON
    protected $hidden = [
        'codigo_encriptado', 
        'codigo_hash'];
    protected $casts = [
        'fecha_venta' => 'datetime',
        'revelada_at' => 'datetime',
        ];

    public static function desdeCodigo(string $plano, array $datos = []): self
    {
        $limpio = strtoupper(trim($plano));

        return new self($datos + [
            'codigo_encriptado' => Crypt::encryptString($limpio),
            'codigo_hash'       => hash('sha256', $limpio),
            'estado'            => self::DISPONIBLE,
        ]);
    }

    public function descifrar(): string
    {
        return Crypt::decryptString($this->codigo_encriptado);
    }

    public function scopeDisponibles($q)
    {
        return $q->where('estado', self::DISPONIBLE);
    }

    public static function etiquetaEstado(int $estado): string
    {
        return match ($estado) {
            self::DISPONIBLE => 'Disponible',
            self::VENDIDA => 'Vendida',
            self::INVALIDADA => 'Invalidada',
            default => 'Desconocido',
        };
    }

    public function detalleVenta() { return $this->belongsTo(DetalleVenta::class, 'venta_detalle_id'); }
    public function productoVariante() { return $this->belongsTo(ProductoVarianteCompra::class, 'producto_variante_id'); }
    public function sucursal() { return $this->belongsTo(Sucursal::class); }
}