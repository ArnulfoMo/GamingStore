<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EdicionSeeder extends Seeder
{
    private const EDICIONES_ESPECIALES = [
        'Elden Ring' => ['Shadow of the Erdtree Deluxe Edition'],
        'Dark Souls III' => ['Deluxe Edition'],
        'Red Dead Redemption 2' => ['Ultimate Edition'],
        'God of War Ragnarök' => ['Digital Deluxe Edition'],
        'Marvel’s Spider-Man 2' => ['Digital Deluxe Edition'],
        'Hogwarts Legacy' => ['Digital Deluxe Edition'],
        'Forza Horizon 5' => ['Deluxe Edition', 'Premium Edition'],
    ];

    public function run(): void
    {
        foreach (VideojuegoSeeder::GAMES as $game) {
            $videojuegoId = DB::table('videojuegos')
                ->where('nombre', $game['nombre'])
                ->value('id');

            $nombres = array_merge(
                ['Estándar'],
                self::EDICIONES_ESPECIALES[$game['nombre']] ?? []
            );

            foreach ($nombres as $nombre) {
                DB::table('ediciones')->updateOrInsert(
                    ['videojuego_id' => $videojuegoId, 'nombre' => $nombre],
                    ['descripcion' => $nombre === 'Estándar'
                        ? 'Edición estándar del videojuego.'
                        : 'Edición especial del videojuego.'],
                );
            }
        }
    }
}
