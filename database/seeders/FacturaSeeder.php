<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacturaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ventas = DB::table('ventas')->where('numero_orden', 'like', 'GS-2026-%')->orderBy('numero_orden')->get();

        foreach ($ventas as $venta) {
            if (DB::table('facturas')->where('venta_id', $venta->id)->exists()) {
                continue;
            }

            $aprobado = DB::table('pagos')->where('venta_id', $venta->id)->where('estado', 2)->exists();
            if (! $aprobado) {
                continue;
            }

            $sucursal = DB::table('sucursales')->find($venta->sucursal_id);
            $tienda = DB::table('tiendas')->find($sucursal->tienda_id);
            $rango = DB::table('rangos_facturacion')->where('tienda_id', $tienda->id)
                ->where('activo', 1)->orderBy('id')->first();
            $cliente = DB::table('users')->find($venta->usuario_id);
            $siguiente = $rango->ultimo_correlativo ? (int) $rango->ultimo_correlativo + 1 : (int) $rango->rango_inicial;
            $numero = str_pad($siguiente, 16, '0', STR_PAD_LEFT);

            DB::transaction(function () use ($venta, $tienda, $rango, $cliente, $numero) {
                DB::table('facturas')->insert([
                    'venta_id' => $venta->id,
                    'rango_facturacion_id' => $rango->id,
                    'numero_factura' => $numero,
                    'CAI' => $rango->cai,
                    'RTN_emisor' => $tienda->RTN,
                    'nombre_cliente' => $cliente->name,
                    'RTN_cliente' => null,
                    'subtotal' => $venta->subtotal,
                    'descuento' => $venta->descuento,
                    'tasa_isv' => $venta->tasa_isv,
                    'ISV' => $venta->ISV,
                    'total' => $venta->total,
                    'fecha_emision' => $venta->fecha,
                    'estado' => 1,
                ]);

                DB::table('rangos_facturacion')->where('id', $rango->id)->update([
                    'ultimo_correlativo' => $numero,
                    'updated_at' => now(),
                ]);
            });
        }
    }
}
