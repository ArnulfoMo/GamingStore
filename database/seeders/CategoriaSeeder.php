<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Videojuegos' => 'Juegos físicos y digitales para distintas plataformas.',
            'Consolas' => 'Consolas de videojuegos y paquetes especiales.',
            'Accesorios' => 'Accesorios y periféricos para videojuegos.',
            'Mandos' => 'Controles y mandos para consolas y PC.',
            'Audio gaming' => 'Auriculares y equipos de audio para jugar.',
            'Tarjetas digitales' => 'Tarjetas prepago y saldo para plataformas.',
            'Almacenamiento' => 'Unidades SSD, memorias y dispositivos para ampliar almacenamiento.',
            'Teclados' => 'Teclados mecánicos y de membrana para jugar.',
            'Ratones' => 'Ratones y alfombrillas para PC.',
            'Monitores' => 'Pantallas y monitores para videojuegos.',
            'Sillas gaming' => 'Sillas y accesorios para el espacio de juego.',
            'Realidad virtual' => 'Visores y accesorios de realidad virtual.',
            'Componentes de PC' => 'Componentes para computadoras de videojuegos.',
            'Cables y adaptadores' => 'Conexiones de video, audio y datos.',
            'Cargadores' => 'Bases y cargadores para dispositivos.',
            'Baterías' => 'Baterías y paquetes de energía para mandos.',
            'Figuras coleccionables' => 'Figuras de personajes de videojuegos.',
            'Repuestos' => 'Piezas de reemplazo para consolas y accesorios.',
            'Software' => 'Licencias y programas para equipos de juego.',
        ] as $nombre => $descripcion) {
            DB::table('categorias')->updateOrInsert(
                ['nombre' => $nombre],
                ['descripcion' => $descripcion, 'activo' => 1],
            );
        }
    }
}
