<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VentaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $compras = DB::table('compras')->where('observaciones', 'like', 'Orden de compra OC-2026-%')
            ->where('estado', 3)->orderBy('observaciones')->get();
        $clientes = DB::table('users')->whereIn('email', array_keys(UserSeeder::CLIENTES))->orderBy('id')->get();

        foreach ($compras as $indice => $compra) {
            $numeroOrden = 'GS-2026-'.str_pad($indice + 1, 4, '0', STR_PAD_LEFT);

            if (DB::table('ventas')->where('numero_orden', $numeroOrden)->exists()) {
                continue;
            }

            $detalle = DB::table('detalle_compras')
                ->join('producto_variantes', 'producto_variantes.id', '=', 'detalle_compras.producto_variante_id')
                ->join('productos', 'productos.id', '=', 'producto_variantes.producto_id')
                ->where('compra_id', $compra->id)
                ->select('producto_variantes.id as variante_id', 'producto_variantes.formato',
                    'producto_variantes.precio', 'producto_variantes.sku', 'productos.nombre', 'detalle_compras.costo_unitario')
                ->first();
            $cliente = $clientes[$indice % $clientes->count()];
            $fisico = $detalle->formato == 1;
            $cantidad = $fisico ? 1 + $indice % 2 : 1;
            $subtotal = round($detalle->precio * $cantidad, 2);
            $isv = round($subtotal * 0.15, 2);
            $envio = $fisico ? 100 : 0;
            $estado = $fisico ? match ($indice % 4) {
                0 => 2,
                1, 2 => 3,
                3 => 4,
            } : 4;

            DB::transaction(function () use ($indice, $numeroOrden, $compra, $detalle, $cliente, $fisico, $cantidad, $subtotal, $isv, $envio, $estado) {
                $ventaId = DB::table('ventas')->insertGetId([
                    'usuario_id' => $cliente->id,
                    'empleado_id' => $compra->empleado_id,
                    'sucursal_id' => $compra->sucursal_id,
                    'direccion_id' => $fisico ? DB::table('usuario_direcciones')
                        ->where('usuario_id', $cliente->id)->where('principal', 1)->value('direccion_id') : null,
                    'numero_orden' => $numeroOrden,
                    'fecha' => now()->subDays(30 - $indice)->setTime(12, 0),
                    'tipo_entrega' => $fisico ? 1 : 3,
                    'subtotal' => $subtotal,
                    'descuento' => 0,
                    'tasa_isv' => 0.15,
                    'ISV' => $isv,
                    'costo_envio' => $envio,
                    'total' => round($subtotal + $isv + $envio, 2),
                    'estado' => $estado,
                ]);

                DB::table('detalle_ventas')->insert([
                    'venta_id' => $ventaId,
                    'producto_variante_id' => $detalle->variante_id,
                    'nombre_producto' => $detalle->nombre,
                    'sku' => $detalle->sku,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $detalle->precio,
                    'descuento' => 0,
                    'tasa_isv' => 0.15,
                    'subtotal' => $subtotal,
                    'costo_unitario' => $detalle->costo_unitario,
                ]);
            });
        }
    }
}
