<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class ClaveDigital extends Model
{
    public const DISPONIBLE = 1;
    public const VENDIDA = 2;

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
        'codigo_hash'
        ];

    // Crea una clave lista para guardar a partir del texto plano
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
}