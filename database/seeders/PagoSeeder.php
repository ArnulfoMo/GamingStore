<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PagoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ventas = DB::table('ventas')->where('numero_orden', 'like', 'GS-2026-%')->orderBy('numero_orden')->get();
        $metodos = DB::table('metodos_pago')->where('estado', 1)->orderBy('id')->get();

        foreach ($ventas as $indice => $venta) {
            DB::table('pagos')->updateOrInsert(['referencia_transaccion' => 'TRX-'.$venta->numero_orden], [
                'venta_id' => $venta->id,
                'metodo_pago_id' => $metodos[$indice % $metodos->count()]->id,
                'monto' => $venta->total,
                'estado' => 2,
                'fecha_pago' => $venta->fecha,
            ]);
        }
    }
}
