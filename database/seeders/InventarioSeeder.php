<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $entradas = DB::table('detalle_compras')
            ->join('compras', 'compras.id', '=', 'detalle_compras.compra_id')
            ->join('producto_variantes', 'producto_variantes.id', '=', 'detalle_compras.producto_variante_id')
            ->where('compras.estado', 3)->where('producto_variantes.formato', 1)
            ->select('compras.sucursal_id', 'detalle_compras.producto_variante_id')
            ->selectRaw('SUM(detalle_compras.cantidad) as cantidad')
            ->groupBy('compras.sucursal_id', 'detalle_compras.producto_variante_id')
            ->orderBy('compras.sucursal_id')->orderBy('detalle_compras.producto_variante_id')->get();

        foreach ($entradas as $indice => $entrada) {
            $salidas = DB::table('detalle_ventas')->join('ventas', 'ventas.id', '=', 'detalle_ventas.venta_id')
                ->where('ventas.sucursal_id', $entrada->sucursal_id)
                ->where('detalle_ventas.producto_variante_id', $entrada->producto_variante_id)
                ->whereIn('ventas.estado', [2, 3, 4])->sum('detalle_ventas.cantidad');

            DB::table('inventario')->updateOrInsert([
                'sucursal_id' => $entrada->sucursal_id,
                'producto_variante_id' => $entrada->producto_variante_id,
            ], [
                'stock' => $entrada->cantidad - $salidas,
                'stock_minimo' => $indice % 5 === 0 ? 5 : 2,
                'estanteria_id' => DB::table('estanterias')->where('sucursal_id', $entrada->sucursal_id)->value('id'),
            ]);
        }
    }
}
