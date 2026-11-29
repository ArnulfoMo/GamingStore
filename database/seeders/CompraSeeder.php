<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $disponibles = DB::table('producto_variantes')->where('activo', 1)
            ->where(function ($consulta) {
                $consulta->whereNull('fecha_disponibilidad')->orWhere('fecha_disponibilidad', '<=', now());
            })->orderBy('id')->get();
        $variantes = $disponibles->where('formato', 1)->take(20)
            ->concat($disponibles->where('formato', 2)->take(10))->values();
        $proveedores = DB::table('proveedores')->orderBy('id')->get();
        $sucursales = DB::table('sucursales')->orderBy('id')->get();

        foreach ($variantes as $indice => $variante) {
            $referencia = 'Orden de compra OC-2026-'.str_pad($indice + 1, 4, '0', STR_PAD_LEFT);

            if (DB::table('compras')->where('observaciones', $referencia)->exists()) {
                continue;
            }

            $sucursal = $sucursales[$indice % $sucursales->count()];
            $cantidad = $variante->formato == 1 ? 5 : 3;
            $costo = round($variante->precio * 0.60, 2);
            $subtotal = round($cantidad * $costo, 2);
            $impuesto = round($subtotal * 0.15, 2);

            DB::transaction(function () use ($indice, $referencia, $sucursal, $proveedores, $variante, $cantidad, $costo, $subtotal, $impuesto) {
                $compraId = DB::table('compras')->insertGetId([
                    'proveedor_id' => $proveedores[$indice % $proveedores->count()]->id,
                    'sucursal_id' => $sucursal->id,
                    'empleado_id' => DB::table('empleados')->where('sucursal_id', $sucursal->id)->value('id'),
                    'fecha' => now()->subDays(60 - $indice)->setTime(10, 0),
                    'subtotal' => $subtotal,
                    'impuesto' => $impuesto,
                    'total' => round($subtotal + $impuesto, 2),
                    'estado' => 3,
                    'observaciones' => $referencia,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('detalle_compras')->insert([
                    'compra_id' => $compraId,
                    'producto_variante_id' => $variante->id,
                    'cantidad' => $cantidad,
                    'costo_unitario' => $costo,
                    'subtotal' => $subtotal,
                ]);
            });
        }
    }
}
