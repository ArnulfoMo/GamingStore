<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstanteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sucursales = DB::table('sucursales')->orderBy('id')->get();

        foreach ($sucursales as $sucursal) {
            DB::table('estanterias')->updateOrInsert(
                ['sucursal_id' => $sucursal->id, 'codigo' => 'A-01'],
                [
                    'pasillo' => 'A',
                    'estante' => '01',
                    'nivel' => '1',
                    'descripcion' => 'Almacenamiento de videojuegos físicos y accesorios de '.$sucursal->nombre.'.',
                    'activo' => 1,
                ],
            );
        }
    }
}
