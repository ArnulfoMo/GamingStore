<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ListaDeseoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientes = DB::table('users')->whereIn('email', array_keys(UserSeeder::CLIENTES))->orderBy('id')->get();
        $variantes = DB::table('producto_variantes')->where('activo', 1)->orderBy('id')->get();

        foreach ($clientes as $indice => $cliente) {
            $variante = $variantes[($indice + 20) % $variantes->count()];

            DB::table('lista_deseos')->updateOrInsert([
                'usuario_id' => $cliente->id,
                'producto_variante_id' => $variante->id,
            ], ['created_at' => now()->subDays($indice)]);
        }
    }
}
