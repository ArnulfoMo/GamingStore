<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmpleadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuarios = DB::table('users')->whereIn('email', array_keys(UserSeeder::OPERADORES))->orderBy('id')->get();
        $sucursales = DB::table('sucursales')->orderBy('id')->get();

        foreach ($usuarios as $indice => $usuario) {
            $nombres = explode(' ', $usuario->name, 2);
            $sucursal = $sucursales[$indice % $sucursales->count()];

            DB::table('empleados')->updateOrInsert(['user_id' => $usuario->id], [
                'sucursal_id' => $sucursal->id,
                'identidad' => '08012026'.str_pad($indice + 1, 5, '0', STR_PAD_LEFT),
                'primer_nombre' => $nombres[0],
                'segundo_nombre' => null,
                'primer_apellido' => $nombres[1],
                'segund_apellido' => null,
                'cargo' => $indice % 2 === 0 ? 'Encargado de almacén' : 'Asesor de ventas',
                'salario' => 14000 + $indice * 250,
            ]);
        }
    }
}
