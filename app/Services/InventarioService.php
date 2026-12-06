<?php

namespace App\Services;

use App\Models\Inventario;
use App\Models\Sucursal;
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

    /** Crea una fila (stock 0) para cada variante activa que no tenga ninguna en inventario. */
    public function completarVariantesSinInventario(): int
    {
        $sucursalId = Sucursal::where('activo', 1)->orderBy('id')->value('id');
        if (! $sucursalId) {
            return 0;
        }

        $faltantes = DB::table('producto_variantes as pv')
            ->leftJoin('inventario as i', 'i.producto_variante_id', '=', 'pv.id')
            ->where('pv.activo', 1)
            ->whereNull('i.id')
            ->pluck('pv.id');

        foreach ($faltantes as $id) {
            Inventario::firstOrCreate(
                ['sucursal_id' => $sucursalId, 'producto_variante_id' => $id],
                ['stock' => 0, 'stock_minimo' => 0, 'estanteria_id' => null]
            );
        }

        return $faltantes->count();
    }

    /** IDs de productos sin stock en ninguna variante activa. Las preventas no cuentan como agotadas. */
    public function productosAgotados(iterable $productoIds): array
    {
        $ids = collect($productoIds)->unique()->values();
        if ($ids->isEmpty()) {
            return [];
        }

        $stock = DB::table('producto_variantes as pv')
            ->leftJoin('inventario as i', 'i.producto_variante_id', '=', 'pv.id')
            ->whereIn('pv.producto_id', $ids)->where('pv.activo', 1)
            ->groupBy('pv.producto_id')
            ->selectRaw('pv.producto_id, COALESCE(SUM(i.stock), 0) as stock')
            ->pluck('stock', 'producto_id');

        $preventas = DB::table('productos as p')
            ->join('videojuegos as v', 'v.id', '=', 'p.videojuego_id')
            ->whereIn('p.id', $ids)->where('v.es_preventa', 1)
            ->where(fn ($q) => $q->whereNull('v.fecha_lanzamiento')
                ->orWhere('v.fecha_lanzamiento', '>', now()->toDateString()))
            ->pluck('p.id')->all();

        return $ids->filter(fn ($id) => (int) ($stock[$id] ?? 0) <= 0 && ! in_array($id, $preventas))
            ->values()->all();
    }
}