<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConsolaSeeder extends Seeder
{
    public function run(): void
    {
        $categoriaId = DB::table('categorias')->where('nombre', 'Consolas')->value('id');

        $consolas = [
            [
                'nombre' => 'PlayStation 5 Slim con lector de discos',
                'sku' => 'GS-CONSOLA-PS5-SLIM-DISC',
                'precio' => 14990.00,
                'descripcion' => 'Consola PlayStation 5 Slim con unidad de discos y control DualSense.',
                'imagen' => 'productos/consolas/ps5-slim.png',
            ],
            [
                'nombre' => 'Xbox Series X 1 TB',
                'sku' => 'GS-CONSOLA-XBOX-SERIES-X-1TB',
                'precio' => 15990.00,
                'descripcion' => 'Consola Xbox Series X con almacenamiento de 1 TB y control inalámbrico.',
                'imagen' => 'productos/consolas/xbox-series-x.png',
            ],
            [
                'nombre' => 'Nintendo Switch OLED',
                'sku' => 'GS-CONSOLA-NINTENDO-SWITCH-OLED',
                'precio' => 8990.00,
                'descripcion' => 'Consola híbrida Nintendo Switch con pantalla OLED.',
                'imagen' => 'productos/consolas/switch-oled.jpg',
            ],
        ];

        foreach ($consolas as $consola) {
            DB::table('productos')->updateOrInsert(
                ['nombre' => $consola['nombre']],
                [
                    'categoria_id' => $categoriaId,
                    'videojuego_id' => null,
                    'descripcion' => $consola['descripcion'],
                    'imagen' => $consola['imagen'],
                    'activo' => 1,
                ],
            );

            $productoId = DB::table('productos')->where('nombre', $consola['nombre'])->value('id');

            DB::table('producto_variantes')->updateOrInsert(
                ['sku' => $consola['sku']],
                [
                    'producto_id' => $productoId,
                    'plataforma_id' => null,
                    'edicion_id' => null,
                    'codigo_barras' => null,
                    'nombre_variante' => $consola['nombre'],
                    'formato' => 1,
                    'precio' => $consola['precio'],
                    'fecha_disponibilidad' => null,
                    'activo' => 1,
                ],
            );
        }
    }
}
