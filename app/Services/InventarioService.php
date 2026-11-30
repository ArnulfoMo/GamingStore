<?php

namespace App\Services;

use App\Models\Inventario;
use DomainException;
use Illuminate\Support\Facades\DB;

class InventarioService
{
    public function disponible(int $sucursalId, int $varianteId): int
    {
        return (int) Inventario::where('sucursal_id', $sucursalId)
            ->where('producto_variante_id', $varianteId)
            ->value('stock');
    }

    public function hayStock(int $sucursalId, int $varianteId, int $cantidad): bool
    {
        return $this->disponible($sucursalId, $varianteId) >= $cantidad;
    }

    public function ingresar(int $sucursalId, int $varianteId, int $cantidad): void
    {
        DB::transaction(function () use ($sucursalId, $varianteId, $cantidad) {
            Inventario::firstOrCreate(
                ['sucursal_id' => $sucursalId, 'producto_variante_id' => $varianteId],
                ['stock' => 0, 'stock_minimo' => 0, 'estanteria_id' => null]
            );

            Inventario::where('sucursal_id', $sucursalId)
                ->where('producto_variante_id', $varianteId)
                ->increment('stock', $cantidad);
        });
    }

    /** Descuento atómico: si no alcanza el stock, no descuenta nada y lanza excepción. */
    public function descontar(int $sucursalId, int $varianteId, int $cantidad): void
    {
        $filas = Inventario::where('sucursal_id', $sucursalId)
            ->where('producto_variante_id', $varianteId)
            ->where('stock', '>=', $cantidad)
            ->decrement('stock', $cantidad);

        if ($filas === 0) {
            throw new DomainException('Stock insuficiente para la variante #'.$varianteId.'.');
        }
    }

    public function alertasBajoMinimo()
    {
        return Inventario::with(['sucursal', 'estanteria', 'productoVariante.producto'])
            ->bajoMinimo()
            ->get();
    }
}