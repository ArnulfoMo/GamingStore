<?php

namespace App\Services;

use App\Models\Inventario;
use App\Models\Sucursal;
use DomainException;
use Illuminate\Support\Collection;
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

    public function stocksPorVariante(iterable $varianteIds, ?int $sucursalId = null): Collection
    {
        $formatos = DB::table('producto_variantes as pv')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->leftJoin('videojuegos as v', 'v.id', '=', 'p.videojuego_id')
            ->whereIn('pv.id', collect($varianteIds)->all())
            ->where('pv.activo', 1)->where('p.activo', 1)
            ->where(fn ($q) => $q->whereNull('v.id')->orWhere('v.activo', 1))
            ->pluck('pv.formato', 'pv.id');

        if ($formatos->isEmpty()) {
            return collect();
        }

        $fisicos = DB::table('inventario')->whereIn('producto_variante_id', $formatos->keys())
            ->when($sucursalId, fn ($q) => $q->where('sucursal_id', $sucursalId))
            ->groupBy('producto_variante_id')
            ->selectRaw('producto_variante_id, SUM(stock) as cantidad')
            ->pluck('cantidad', 'producto_variante_id');
        $digitales = DB::table('claves_digitales')->whereIn('producto_variante_id', $formatos->keys())
            ->where('estado', 1)
            ->when($sucursalId, fn ($q) => $q->where('sucursal_id', $sucursalId))
            ->groupBy('producto_variante_id')
            ->selectRaw('producto_variante_id, COUNT(*) as cantidad')
            ->pluck('cantidad', 'producto_variante_id');

        return $formatos->map(fn ($formato, $id) => (int) ((int) $formato === 2
            ? ($digitales[$id] ?? 0)
            : ($fisicos[$id] ?? 0)));
    }

    public function preventas(iterable $varianteIds): Collection
    {
        return DB::table('producto_variantes as pv')
            ->join('productos as p', 'p.id', '=', 'pv.producto_id')
            ->join('videojuegos as v', 'v.id', '=', 'p.videojuego_id')
            ->whereIn('pv.id', collect($varianteIds)->all())
            ->where('pv.activo', 1)->where('p.activo', 1)->where('v.activo', 1)
            ->where('v.es_preventa', 1)
            ->where(fn ($q) => $q->whereNull('v.fecha_lanzamiento')->orWhere('v.fecha_lanzamiento', '>', now()->toDateString()))
            ->pluck('v.fecha_lanzamiento', 'pv.id');
    }

    public function stockVariante(int $varianteId, ?int $sucursalId = null): ?int
    {
        if ($this->preventas([$varianteId])->has($varianteId)) {
            return null;
        }

        return (int) $this->stocksPorVariante([$varianteId], $sucursalId)->get($varianteId, 0);
    }

    /** IDs de productos sin stock en ninguna variante activa. Las preventas no cuentan como agotadas. */
    public function productosAgotados(iterable $productoIds): array
    {
        $ids = collect($productoIds)->unique()->values();
        if ($ids->isEmpty()) {
            return [];
        }

        $variantes = DB::table('producto_variantes')->whereIn('producto_id', $ids)
            ->where('activo', 1)->get(['id', 'producto_id']);
        $stocks = $this->stocksPorVariante($variantes->pluck('id'));
        $preventas = $this->preventas($variantes->pluck('id'));
        $disponibles = $variantes->filter(fn ($v) => $stocks->get($v->id, 0) > 0 || $preventas->has($v->id))
            ->pluck('producto_id');

        return $ids->diff($disponibles)->values()->all();
    }
}
