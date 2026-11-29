<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarritoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientes = DB::table('users')->whereIn('email', array_keys(UserSeeder::CLIENTES))->orderBy('id')->get();
        $variantes = DB::table('producto_variantes')->where('activo', 1)->orderBy('id')->get();

        foreach ($clientes as $indice => $cliente) {
            DB::table('carritos')->updateOrInsert(['usuario_id' => $cliente->id, 'estado' => 1], [
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $carritoId = DB::table('carritos')->where('usuario_id', $cliente->id)->where('estado', 1)->value('id');
            $variante = $variantes[$indice % $variantes->count()];

            DB::table('carrito_detalles')->updateOrInsert([
                'carrito_id' => $carritoId,
                'producto_variante_id' => $variante->id,
            ], [
                'cantidad' => 1 + $indice % 3,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
