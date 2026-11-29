<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RangoFacturacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tiendas = DB::table('tiendas')->orderBy('id')->get();

        foreach ($tiendas as $indice => $tienda) {
            $codigo = strtoupper(substr(hash('sha256', $tienda->RTN), 0, 32));
            $cai = implode('-', str_split($codigo, 6));
            $prefijo = str_pad($indice + 1, 3, '0', STR_PAD_LEFT).'00101';
            $rango = DB::table('rangos_facturacion')->where('cai', $cai)->first();

            DB::table('rangos_facturacion')->updateOrInsert(['cai' => $cai], [
                'tienda_id' => $tienda->id,
                'rango_inicial' => $prefijo.'00000001',
                'rango_final' => $prefijo.'00009999',
                'ultimo_correlativo' => $rango->ultimo_correlativo ?? null,
                'fecha_limite' => now()->addYear()->toDateString(),
                'activo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
