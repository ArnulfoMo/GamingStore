<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PrecioPromocionalService
{
    /** @return array<int, array{precio: float, precio_original: float, promocion: ?string, vence: ?string}> */
    public function paraVariantes(iterable $variantes): array
    {
        $ids = collect($variantes)->map(fn ($variante) => (int) (is_object($variante) ? $variante->id : $variante))
            ->filter()->unique()->values();
        if ($ids->isEmpty()) return [];

        $ahora = now();
        $promociones = DB::table('promocion_productos as pp')
            ->join('promociones as promo', 'promo.id', '=', 'pp.promocion_id')
            ->whereIn('pp.producto_variante_id', $ids)
            ->where('promo.activo', 1)
            ->where('promo.fecha_inicio', '<=', $ahora)
            ->where('promo.fecha_fin', '>=', $ahora)
            ->orderBy('promo.fecha_fin')
            ->get(['pp.producto_variante_id', 'promo.nombre', 'promo.tipo_descuento', 'promo.valor_descuento', 'promo.fecha_fin'])
            ->groupBy('producto_variante_id');

        $precios = [];
        foreach (DB::table('producto_variantes')->whereIn('id', $ids)->get(['id', 'precio']) as $variante) {
            $original = (float) $variante->precio;
            $mejorPrecio = $original;
            $mejorPromo = null;
            foreach ($promociones->get($variante->id, collect()) as $promo) {
                $descuento = (float) $promo->valor_descuento;
                $precio = (int) $promo->tipo_descuento === 1
                    ? $original * (1 - min(100, $descuento) / 100)
                    : max(0, $original - $descuento);
                if ($precio < $mejorPrecio) {
                    $mejorPrecio = $precio;
                    $mejorPromo = $promo;
                }
            }
            $precios[(int) $variante->id] = [
                'precio' => round($mejorPrecio, 2),
                'precio_original' => $original,
                'promocion' => $mejorPromo?->nombre,
                'vence' => $mejorPromo ? $mejorPromo->fecha_fin : null,
            ];
        }

        return $precios;
    }
}
