<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlataformaSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'PlayStation 5' => 'Consola de sobremesa de Sony, generación actual.',
            'PlayStation 4' => 'Consola de sobremesa de Sony.',
            'Xbox Series X|S' => 'Consolas de sobremesa de Microsoft, generación actual.',
            'Nintendo Switch' => 'Consola híbrida de Nintendo.',
            'Nintendo Switch 2' => 'Consola de nueva generación de Nintendo.',
            'PC' => 'Computadora personal con sistema Windows.',
            'PlayStation 3' => 'Consola de sobremesa de Sony.',
            'PlayStation 2' => 'Consola clásica de Sony.',
            'PlayStation' => 'Primera consola de sobremesa de Sony.',
            'PlayStation Vita' => 'Consola portátil de Sony.',
            'PSP' => 'Consola portátil PlayStation Portable.',
            'Xbox One' => 'Consola de sobremesa de Microsoft.',
            'Xbox 360' => 'Consola de sobremesa de Microsoft.',
            'Xbox' => 'Primera consola Xbox de Microsoft.',
            'Nintendo Wii U' => 'Consola de sobremesa de Nintendo.',
            'Nintendo Wii' => 'Consola de Nintendo con controles de movimiento.',
            'Nintendo 3DS' => 'Consola portátil de Nintendo.',
            'Nintendo DS' => 'Consola portátil de doble pantalla.',
            'Nintendo GameCube' => 'Consola clásica de sobremesa de Nintendo.',
            'Game Boy Advance' => 'Consola portátil clásica de Nintendo.',
        ] as $nombre => $descripcion) {
            DB::table('plataformas')->updateOrInsert(
                ['nombre' => $nombre],
                ['descripcion' => $descripcion, 'logo' => null, 'activo' => 1, 'created_at' => now(), 'updated_at' => now()],
            );
        }
    }
}
