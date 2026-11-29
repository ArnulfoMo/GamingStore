<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VideojuegoMediaSeeder extends Seeder
{
    private const MEDIA = [
        'The Legend of Zelda: Tears of the Kingdom' => ['juegos/zelda-totk/portada.jpg', 'uHGShqcAHlQ'],
        'Super Mario Bros. Wonder' => ['juegos/super-mario-wonder/portada.png', 'XvQNlGKNC6o'],
        'Mario Kart 8 Deluxe' => ['juegos/mario-kart-8-deluxe/portada.jpg', 'tKlRN2YpxRE'],
        'Elden Ring' => ['juegos/elden-ring/portada.avif', 'qqiC88f9ogU'],
        'Dark Souls III' => ['juegos/dark-souls-iii/portada.jpg', 'cWBwFhUv1-8'],
        'Sekiro: Shadows Die Twice' => ['juegos/sekiro/portada.jpg', 'rXMX4YJ7Lks'],
        'Cyberpunk 2077' => ['juegos/cyberpunk-2077/portada.jpg', 'UnA7tepsc7s'],
        'The Witcher 3: Wild Hunt' => ['juegos/witcher-3/portada.jpg', 'ehjJ614QfeM'],
        'Red Dead Redemption 2' => ['juegos/red-dead-redemption-2/portada.jpg', 'eaW0tYpxyp0'],
        'Grand Theft Auto V' => ['juegos/gta-v/portada.jpg', 'hvoD7ehZPcM'],
        'God of War Ragnarök' => ['juegos/god-of-war-ragnarok/portada.avif', 'g1wr0DfV73E'],
        'Marvel’s Spider-Man 2' => ['juegos/spider-man-2/portada.jpg', '9fVYKsEmuRo'],
        'Horizon Forbidden West' => ['juegos/horizon-forbidden-west/portada.jpg', 'WpgXz5Z9v-U'],
        'Ghost of Tsushima Director’s Cut' => ['juegos/ghost-of-tsushima/portada.jpg', 'sc4_dXjkCl8'],
        'Forza Horizon 5' => ['juegos/forza-horizon-5/portada.jpg', 'Rv7xLt5yNsM'],
        'Halo Infinite' => ['juegos/halo-infinite/portada.jpg', 'PyMlV5_HRWk'],
        'Gears 5' => ['juegos/gears-5/portada.jpg', 'q_Qi14S4Djw'],
        'Resident Evil 4' => ['juegos/resident-evil-4/portada.jpg', 'eR1jueJOXPo'],
        'Resident Evil Village' => ['juegos/resident-evil-village/portada.jpg', 'QKocYiRHYlI'],
        'Street Fighter 6' => ['juegos/street-fighter-6/portada.jpg', '4EnsDg6DCTE'],
        'Final Fantasy VII Remake Intergrade' => ['juegos/ff7-remake/portada.jpg', 'ERgrFVhL-n4'],
        'Final Fantasy XVI' => ['juegos/final-fantasy-xvi/portada.jpg', 'aPT26Dd3OzE'],
        'Baldur’s Gate 3' => ['juegos/baldurs-gate-3/portada.jpg', '1T22wNvoNiU'],
        'Hogwarts Legacy' => ['juegos/hogwarts-legacy/portada.jpg', 'hyjWaEBZ6TI'],
        'Mortal Kombat 1' => ['juegos/mortal-kombat-1/portada.jpg', 'MYa7L4jp11E'],
        'Hollow Knight' => ['juegos/hollow-knight/portada.jpg', 'UAO2urG23S4'],
        'Hollow Knight: Silksong' => ['juegos/silksong/portada.jpg', '6XGeJwsUP9c'],
        'Dead Cells' => ['juegos/dead-cells/portada.jpg', 'RvGaSPTcTxc'],
        'The Legend of Zelda: Ocarina of Time' => ['juegos/ocarina-of-time/portada.jpg', '8v8eDMh1o3g'],
        'Grand Theft Auto VI' => ['juegos/gta-vi/portada.webp', 'QdBZY2fkU-0'],
    ];

    public function run(): void
    {
        foreach (self::MEDIA as $nombre => [$portada, $video]) {
            if (is_file(public_path($portada))) {
                DB::table('videojuegos')->where('nombre', $nombre)->update([
                    'portada' => $portada,
                    'trailer' => 'https://www.youtube.com/watch?v='.$video,
                ]);
            }
        }
    }
}
