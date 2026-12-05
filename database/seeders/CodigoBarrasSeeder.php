<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CodigoBarrasSeeder extends Seeder
{
    /** Códigos de barras de demostración (EAN-13 ficticios) para variantes físicas sin código. */
    public function run(): void
    {
        $variantes = DB::table('producto_variantes')
            ->where('formato', 1)
            ->whereNull('codigo_barras')
            ->orderBy('id')
            ->get(['id']);

        foreach ($variantes as $variante) {
            DB::table('producto_variantes')
                ->where('id', $variante->id)
                ->update(['codigo_barras' => '740'.str_pad($variante->id, 9, '0', STR_PAD_LEFT)]);
        }
    }
}