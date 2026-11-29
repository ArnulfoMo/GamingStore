<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsuarioDireccionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientes = DB::table('users')->whereIn('email', array_keys(UserSeeder::CLIENTES))->orderBy('id')->get();

        foreach ($clientes as $cliente) {
            $direccion = DireccionSeeder::CLIENTES[$cliente->email];
            $direccionId = DB::table('direcciones')->where('ciudad', $direccion['ciudad'])->where('calle', $direccion['calle'])->value('id');
            $otraPrincipal = DB::table('usuario_direcciones')->where('usuario_id', $cliente->id)
                ->where('direccion_id', '!=', $direccionId)->where('principal', 1)->exists();

            DB::table('usuario_direcciones')->updateOrInsert(
                ['usuario_id' => $cliente->id, 'direccion_id' => $direccionId],
                ['principal' => $otraPrincipal ? 0 : 1],
            );
        }
    }
}
