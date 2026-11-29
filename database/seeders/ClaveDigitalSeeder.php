<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class ClaveDigitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $compras = DB::table('detalle_compras')
            ->join('compras', 'compras.id', '=', 'detalle_compras.compra_id')
            ->join('producto_variantes', 'producto_variantes.id', '=', 'detalle_compras.producto_variante_id')
            ->where('compras.estado', 3)->where('producto_variantes.formato', 2)
            ->where('compras.observaciones', 'like', 'Orden de compra OC-2026-%')
            ->select('detalle_compras.compra_id', 'detalle_compras.producto_variante_id', 'detalle_compras.cantidad',
                'compras.sucursal_id', 'compras.fecha', 'producto_variantes.sku')
            ->orderBy('compras.id')->get();
        $asignadas = [];

        foreach ($compras as $compra) {
            $ventas = DB::table('detalle_ventas')->join('ventas', 'ventas.id', '=', 'detalle_ventas.venta_id')
                ->where('detalle_ventas.producto_variante_id', $compra->producto_variante_id)
                ->where('ventas.sucursal_id', $compra->sucursal_id)->whereIn('ventas.estado', [2, 3, 4])
                ->where('ventas.numero_orden', 'like', 'GS-2026-%')
                ->select('detalle_ventas.id', 'detalle_ventas.cantidad', 'ventas.fecha')->orderBy('detalle_ventas.id')->get();
            $vendidas = [];

            foreach ($ventas as $venta) {
                for ($unidad = 0; $unidad < $venta->cantidad; $unidad++) {
                    $vendidas[] = $venta;
                }
            }

            $grupo = $compra->sucursal_id.'-'.$compra->producto_variante_id;
            $asignadas[$grupo] = $asignadas[$grupo] ?? 0;

            for ($numero = 1; $numero <= $compra->cantidad; $numero++) {
                $referencia = $compra->sku.'-'.$compra->compra_id.'-'.$numero;
                $codigo = strtoupper(substr(hash('sha256', $referencia), 0, 25));
                $codigo = implode('-', str_split($codigo, 5));
                $venta = $vendidas[$asignadas[$grupo]] ?? null;
                $asignadas[$grupo]++;

                DB::table('claves_digitales')->updateOrInsert(['codigo_hash' => hash('sha256', $codigo)], [
                    'producto_variante_id' => $compra->producto_variante_id,
                    'sucursal_id' => $compra->sucursal_id,
                    'venta_detalle_id' => $venta->id ?? null,
                    'codigo_encriptado' => Crypt::encryptString($codigo),
                    'estado' => $venta ? 2 : 1,
                    'fecha_venta' => $venta->fecha ?? null,
                    'revelada_at' => null,
                    'created_at' => $compra->fecha,
                ]);
            }
        }
    }
}
