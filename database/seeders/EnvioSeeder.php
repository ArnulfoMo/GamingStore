<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class EnvioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ventas = DB::table('ventas')->where('numero_orden', 'like', 'GS-2026-%')
            ->where('tipo_entrega', 1)->orderBy('numero_orden')->get();
        $empresas = DB::table('empresas_envio')->where('activo', 1)
            ->where('nombre', '!=', 'Retiro en sucursal')->orderBy('id')->get();

        foreach ($ventas as $indice => $venta) {
            $estado = 1 + $indice % 4;
            $fecha = Carbon::parse($venta->fecha);

            DB::table('envios')->updateOrInsert(['numero_seguimiento' => 'ENV-'.$venta->numero_orden], [
                'venta_id' => $venta->id,
                'empresa_envio_id' => $empresas[$indice % $empresas->count()]->id,
                'sucursal_id' => $venta->sucursal_id,
                'estado' => $estado,
                'fecha_despacho' => $estado >= 3 ? $fecha->copy()->addDay() : null,
                'fecha_entrega_estimada' => $fecha->copy()->addDays(4),
                'fecha_entrega' => $estado === 4 ? $fecha->copy()->addDays(3) : null,
                'observaciones' => 'Entregar el paquete sellado al titular de la compra.',
                'created_at' => $fecha,
                'updated_at' => $fecha->copy()->addDays($estado === 4 ? 3 : ($estado === 3 ? 1 : 0)),
            ]);
        }
    }
}
