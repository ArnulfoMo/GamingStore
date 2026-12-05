<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VideojuegoSeeder extends Seeder
{
    // Requisitos de Windows tomados de las fichas de Steam.
    // Solo se asignan a juegos cuyo listado de plataformas incluye PC.
    private const REQUISITOS_PC = [
        'Elden Ring' => "MÍNIMOS\nSO: Windows 10\nProcesador: Intel Core i5-8400 / AMD Ryzen 3 3300X\nMemoria: 12 GB RAM\nGráficos: NVIDIA GTX 1060 3 GB / AMD RX 580 4 GB\nDirectX: 12\nAlmacenamiento: 60 GB\n\nRECOMENDADOS\nSO: Windows 10/11\nProcesador: Intel Core i7-8700K / AMD Ryzen 5 3600X\nMemoria: 16 GB RAM\nGráficos: NVIDIA GTX 1070 8 GB / AMD RX Vega 56 8 GB\nDirectX: 12\nAlmacenamiento: 60 GB",
        'Dark Souls III' => "MÍNIMOS\nSO: Windows 7 SP1 / 8.1 / 10 (64 bits)\nProcesador: Intel Core i3-2100 / AMD FX-6300\nMemoria: 4 GB RAM\nGráficos: NVIDIA GTX 750 Ti / AMD Radeon HD 7950\nDirectX: 11\nAlmacenamiento: 25 GB\n\nRECOMENDADOS\nSO: Windows 7 SP1 / 8.1 / 10 (64 bits)\nProcesador: Intel Core i7-3770 / AMD FX-8350\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 970 / AMD Radeon R9 series\nDirectX: 11\nAlmacenamiento: 25 GB",
        'Sekiro: Shadows Die Twice' => "MÍNIMOS\nSO: Windows 7 / 8 / 10 (64 bits)\nProcesador: Intel Core i3-2100 / AMD FX-6300\nMemoria: 4 GB RAM\nGráficos: NVIDIA GTX 760 / AMD Radeon HD 7950\nDirectX: 11\nAlmacenamiento: 25 GB\n\nRECOMENDADOS\nSO: Windows 7 / 8 / 10 (64 bits)\nProcesador: Intel Core i5-2500K / AMD Ryzen 5 1400\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 970 / AMD Radeon RX 570\nDirectX: 11\nAlmacenamiento: 25 GB",
        'Cyberpunk 2077' => "MÍNIMOS\nSO: Windows 10 (64 bits)\nProcesador: Intel Core i7-6700 / AMD Ryzen 5 1600\nMemoria: 12 GB RAM\nGráficos: NVIDIA GTX 1060 6 GB / AMD RX 580 8 GB / Intel Arc A380\nDirectX: 12\nAlmacenamiento: 70 GB (SSD requerido)\n\nRECOMENDADOS\nSO: Windows 10 (64 bits)\nProcesador: Intel Core i7-12700 / AMD Ryzen 7 7800X3D\nMemoria: 16 GB RAM\nGráficos: NVIDIA RTX 2060 SUPER / AMD RX 5700 XT / Intel Arc A770\nDirectX: 12\nAlmacenamiento: 70 GB (SSD requerido)",
        'The Witcher 3: Wild Hunt' => "MÍNIMOS\nSO: Windows 7/8 (64 bits)\nProcesador: Intel Core i5-2500K / AMD A10-5800K\nMemoria: 6 GB RAM\nGráficos: NVIDIA GTX 660 / AMD Radeon HD 7870\nDirectX: 11\nAlmacenamiento: 50 GB\n\nRECOMENDADOS\nSO: Windows 10/11 (64 bits)\nProcesador: Intel Core i5-7400 / AMD Ryzen 5 1600\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 1070 / AMD Radeon RX 480\nDirectX: 12\nAlmacenamiento: 50 GB",
        'Red Dead Redemption 2' => "MÍNIMOS\nSO: Windows 10 (64 bits)\nProcesador: Intel Core i5-2500K / AMD FX-6300\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 770 2 GB / AMD Radeon R9 280 3 GB\nAlmacenamiento: 150 GB\n\nRECOMENDADOS\nSO: Windows 10 (64 bits)\nProcesador: Intel Core i7-4770K / AMD Ryzen 5 1500X\nMemoria: 12 GB RAM\nGráficos: NVIDIA GTX 1060 6 GB / AMD Radeon RX 480 4 GB\nAlmacenamiento: 150 GB",
        'Grand Theft Auto V' => "MÍNIMOS\nSO: Windows 10 (último Service Pack)\nProcesador: Intel Core i7-4770 / AMD FX-9590\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 1630 4 GB / AMD RX 6400 4 GB\nAlmacenamiento: 105 GB SSD\n\nRECOMENDADOS\nSO: Windows 11\nProcesador: Intel Core i5-9600K / AMD Ryzen 5 3600\nMemoria: 16 GB RAM\nGráficos: NVIDIA RTX 3060 8 GB / AMD RX 6600 XT 8 GB\nAlmacenamiento: 105 GB SSD compatible con DirectStorage",
        'God of War Ragnarök' => "MÍNIMOS\nSO: Windows 10 20H1\nProcesador: Intel Core i5-4670K / AMD Ryzen 3 1200\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 1060 6 GB / AMD RX 5500 XT 8 GB / Intel Arc A750\nDirectX: 12\nAlmacenamiento: 190 GB\n\nRECOMENDADOS\nSO: Windows 10 20H1\nProcesador: Intel Core i5-8600 / AMD Ryzen 5 3600\nMemoria: 16 GB RAM\nGráficos: NVIDIA RTX 2060 Super / AMD RX 5700 / Intel Arc A770\nDirectX: 12\nAlmacenamiento: 190 GB",
        'Marvel’s Spider-Man 2' => "MÍNIMOS\nSO: Windows 10/11 (64 bits, versión 1909 o superior)\nProcesador: Intel Core i3-8100 / AMD Ryzen 3 3100\nMemoria: 16 GB RAM\nGráficos: NVIDIA GTX 1650 / AMD RX 5500 XT\nAlmacenamiento: 140 GB (SSD requerido)\n\nRECOMENDADOS\nSO: Windows 10/11 (64 bits, versión 1909 o superior)\nProcesador: Intel Core i5-8400 / AMD Ryzen 5 3600\nMemoria: 16 GB RAM\nGráficos: NVIDIA RTX 3060 / AMD RX 5700\nAlmacenamiento: 140 GB (SSD requerido)",
        'Horizon Forbidden West' => "MÍNIMOS\nSO: Windows 10 64 bits (versión 1909 o superior)\nProcesador: Intel Core i3-8100 / AMD Ryzen 3 1300X\nMemoria: 16 GB RAM\nGráficos: NVIDIA GTX 1650 4 GB / AMD RX 5500 XT 4 GB\nAlmacenamiento: 150 GB SSD\n\nRECOMENDADOS\nSO: Windows 10 64 bits (versión 1909 o superior)\nProcesador: Intel Core i5-8600 / AMD Ryzen 5 3600\nMemoria: 16 GB RAM\nGráficos: NVIDIA RTX 3060 / AMD RX 5700\nAlmacenamiento: 150 GB SSD",
        'Ghost of Tsushima Director’s Cut' => "MÍNIMOS\nSO: Windows 10\nProcesador: Intel Core i3-7100 / AMD Ryzen 3 1200\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 960 / AMD RX 5500 XT\nAlmacenamiento: 75 GB (SSD recomendado)\n\nRECOMENDADOS\nSO: Windows 10\nProcesador: Intel Core i5-8600 / AMD Ryzen 5 3600\nMemoria: 16 GB RAM\nGráficos: NVIDIA RTX 2060 / AMD RX 5600 XT\nAlmacenamiento: 75 GB SSD",
        'Forza Horizon 5' => "MÍNIMOS\nSO: Windows 10 versión 18362.0 o superior\nProcesador: Intel Core i5-4460 / AMD Ryzen 3 1200\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 970 / AMD RX 470 / Intel Arc A380\nDirectX: 12\nAlmacenamiento: 110 GB\n\nRECOMENDADOS\nSO: Windows 10 versión 18362.0 o superior\nProcesador: Intel Core i5-8400 / AMD Ryzen 5 1500X\nMemoria: 16 GB RAM\nGráficos: NVIDIA GTX 1070 / AMD RX 590 / Intel Arc A750\nDirectX: 12\nAlmacenamiento: 110 GB",
        'Halo Infinite' => "MÍNIMOS\nSO: Windows 10 RS5 (64 bits)\nProcesador: AMD Ryzen 5 1600 / Intel Core i5-4440\nMemoria: 8 GB RAM\nGráficos: AMD RX 570 / NVIDIA GTX 1050 Ti\nDirectX: 12\nAlmacenamiento: 50 GB\n\nRECOMENDADOS\nSO: Windows 10 19H2 (64 bits)\nProcesador: AMD Ryzen 7 3700X / Intel Core i7-9700K\nMemoria: 16 GB RAM\nGráficos: AMD RX 5700 XT / NVIDIA RTX 2070\nDirectX: 12\nAlmacenamiento: 50 GB",
        'Gears 5' => "MÍNIMOS\nSO: Windows 7 SP1 / Windows 10 (64 bits)\nProcesador: AMD FX-6000 / Intel Core i3 Skylake\nMemoria: 8 GB RAM\nGráficos: AMD Radeon R9 280 / NVIDIA GTX 760 (Windows 10)\nDirectX: 12\nAlmacenamiento: 80 GB\n\nRECOMENDADOS\nSO: Windows 10 (64 bits)\nProcesador: AMD Ryzen 3 / Intel Core i5 Skylake\nMemoria: 8 GB RAM\nGráficos: AMD RX 570 / NVIDIA GTX 970\nDirectX: 12\nAlmacenamiento: 80 GB",
        'Resident Evil 4' => "MÍNIMOS\nSO: Windows 10 (64 bits)\nProcesador: AMD Ryzen 3 1200 / Intel Core i5-7500\nMemoria: 8 GB RAM\nGráficos: AMD RX 560 4 GB / NVIDIA GTX 1050 Ti 4 GB\nDirectX: 12\n\nRECOMENDADOS\nSO: Windows 10/11 (64 bits)\nProcesador: AMD Ryzen 5 3600 / Intel Core i7-8700\nMemoria: 16 GB RAM\nGráficos: AMD RX 5700 / NVIDIA GTX 1070\nDirectX: 12",
        'Resident Evil Village' => "MÍNIMOS\nSO: Windows 10 (64 bits)\nProcesador: AMD Ryzen 3 1200 / Intel Core i5-7500\nMemoria: 8 GB RAM\nGráficos: AMD RX 560 4 GB / NVIDIA GTX 1050 Ti 4 GB\nDirectX: 12\n\nRECOMENDADOS\nSO: Windows 10/11 (64 bits)\nProcesador: AMD Ryzen 5 3600 / Intel Core i7-8700\nMemoria: 16 GB RAM\nGráficos: AMD RX 5700 / NVIDIA GTX 1070\nDirectX: 12",
        'Street Fighter 6' => "MÍNIMOS\nSO: Windows 10 (64 bits)\nProcesador: Intel Core i5-7500 / AMD Ryzen 3 1200\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 1060 6 GB / AMD RX 580 4 GB\nDirectX: 12\nAlmacenamiento: 60 GB\n\nRECOMENDADOS\nSO: Windows 10/11 (64 bits)\nProcesador: Intel Core i7-8700 / AMD Ryzen 5 3600\nMemoria: 16 GB RAM\nGráficos: NVIDIA RTX 2070 / AMD RX 5700 XT\nDirectX: 12\nAlmacenamiento: 60 GB",
        'Final Fantasy VII Remake Intergrade' => "MÍNIMOS\nSO: Windows 10 (64 bits, versión 2004 o posterior)\nProcesador: AMD FX-8350 / Intel Core i5-3330\nMemoria: 8 GB RAM\nGráficos: AMD RX 480 / NVIDIA GTX 780 (3 GB VRAM)\nDirectX: 12\nAlmacenamiento: 100 GB\n\nRECOMENDADOS\nSO: Windows 10 (64 bits, versión 2004 o posterior)\nProcesador: AMD Ryzen 3 3100 / Intel Core i7-3770\nMemoria: 12 GB RAM\nGráficos: AMD RX 5700 / NVIDIA GTX 1080 (8 GB VRAM)\nDirectX: 12\nAlmacenamiento: 100 GB",
        'Final Fantasy XVI' => "MÍNIMOS\nSO: Windows 10/11 (64 bits)\nProcesador: AMD Ryzen 5 1600 / Intel Core i5-8400\nMemoria: 16 GB RAM\nGráficos: AMD RX 5700 / Intel Arc A580 / NVIDIA GTX 1070 (8 GB VRAM)\nDirectX: 12\nAlmacenamiento: 170 GB SSD\n\nRECOMENDADOS\nSO: Windows 10/11 (64 bits)\nProcesador: AMD Ryzen 7 5700X / Intel Core i7-10700\nMemoria: 16 GB RAM\nGráficos: AMD RX 6700 XT / NVIDIA RTX 2080 (8 GB VRAM)\nDirectX: 12\nAlmacenamiento: 170 GB SSD",
        'Baldur’s Gate 3' => "MÍNIMOS\nSO: Windows 10 (64 bits)\nProcesador: Intel Core i5-4690 / AMD FX-8350\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 970 / AMD RX 480 / Intel Arc A380 (4 GB+)\nDirectX: 11\nAlmacenamiento: 150 GB (SSD requerido)\n\nRECOMENDADOS\nSO: Windows 10 (64 bits)\nProcesador: Intel Core i7-8700K / AMD Ryzen 5 3600\nMemoria: 16 GB RAM\nGráficos: NVIDIA RTX 2060 Super / AMD RX 5700 XT / Intel Arc A580 (8 GB+)\nDirectX: 11\nAlmacenamiento: 150 GB (SSD requerido)",
        'Hogwarts Legacy' => "MÍNIMOS\nSO: Windows 10 (64 bits)\nProcesador: Intel Core i5-6600 / AMD Ryzen 5 1400\nMemoria: 16 GB RAM\nGráficos: NVIDIA GTX 960 4 GB / AMD RX 470 4 GB\nDirectX: 12\nAlmacenamiento: 85 GB\n\nRECOMENDADOS\nSO: Windows 10 (64 bits)\nProcesador: Intel Core i7-8700 / AMD Ryzen 5 3600\nMemoria: 16 GB RAM\nGráficos: NVIDIA GTX 1080 Ti / AMD RX 5700 XT / Intel Arc A770\nDirectX: 12\nAlmacenamiento: 85 GB SSD",
        'Mortal Kombat 1' => "MÍNIMOS\nSO: Windows 10 (64 bits)\nProcesador: Intel Core i5-6600 / AMD Ryzen 3 3100 o Ryzen 5 2600\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 1660 / AMD RX 590 / Intel Arc A750\nDirectX: 12\nAlmacenamiento: 140 GB\n\nRECOMENDADOS\nSO: Windows 10/11 (64 bits)\nProcesador: Intel Core i5-8400 / AMD Ryzen 5 3600X\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 2080 Ti / AMD RX 5700 XT / Intel Arc A770\nDirectX: 12\nAlmacenamiento: 140 GB",
        'Hollow Knight' => "MÍNIMOS\nSO: Windows 10 versión 21H1 o superior\nProcesador: Intel Core i3-3240 / AMD FX-4300\nMemoria: 4 GB RAM\nGráficos: NVIDIA GTX 560 Ti 1 GB / AMD Radeon HD 7750 1 GB\nDirectX: 10\nAlmacenamiento: 9 GB\n\nRECOMENDADOS\nSO: Windows 10 versión 21H1 o superior\nProcesador: Intel Core i5-3470\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 1050 2 GB / AMD Radeon R9 380 2 GB\nDirectX: 10\nAlmacenamiento: 9 GB",
        'Hollow Knight: Silksong' => "MÍNIMOS\nSO: Windows 10 versión 21H1 o superior\nProcesador: Intel Core i3-3240 / AMD FX-4300\nMemoria: 4 GB RAM\nGráficos: NVIDIA GTX 560 Ti 1 GB / AMD Radeon HD 7750 1 GB\nDirectX: 10\nAlmacenamiento: 8 GB\n\nRECOMENDADOS\nSO: Windows 10 versión 21H1 o superior\nProcesador: Intel Core i5-3470\nMemoria: 8 GB RAM\nGráficos: NVIDIA GTX 1050 2 GB / AMD Radeon R9 380 2 GB\nDirectX: 10\nAlmacenamiento: 8 GB",
        'Dead Cells' => "MÍNIMOS\nSO: Windows 7 o superior\nProcesador: Intel Core i5 o superior\nMemoria: 2 GB RAM\nGráficos: NVIDIA 450 GTS / AMD Radeon HD 5750 o superior\nAlmacenamiento: 500 MB\n\nRECOMENDADOS\nSO: Windows 7 o superior\nProcesador: Intel Core i5 o superior\nMemoria: 4 GB RAM\nGráficos: NVIDIA GTX 460 / AMD Radeon HD 7800 o superior\nAlmacenamiento: 500 MB",
    ];

    public const GAMES = [
        ['nombre' => 'The Legend of Zelda: Tears of the Kingdom', 'fecha' => '2023-05-12', 'esrb' => 'E10+', 'desarrollador' => 'Nintendo EPD', 'generos' => ['Aventura', 'Acción'], 'plataformas' => ['Nintendo Switch'], 'descripcion' => 'Explora Hyrule y sus islas flotantes en una aventura de mundo abierto.'],
        ['nombre' => 'Super Mario Bros. Wonder', 'fecha' => '2023-10-20', 'esrb' => 'E', 'desarrollador' => 'Nintendo EPD', 'generos' => ['Plataformas', 'Familiar'], 'plataformas' => ['Nintendo Switch'], 'descripcion' => 'Aventura de plataformas de desplazamiento lateral en el Reino Flor.'],
        ['nombre' => 'Mario Kart 8 Deluxe', 'fecha' => '2017-04-28', 'esrb' => 'E', 'desarrollador' => 'Nintendo EPD', 'generos' => ['Carreras', 'Familiar'], 'plataformas' => ['Nintendo Switch'], 'descripcion' => 'Carreras arcade con personajes y circuitos del universo Mario.'],
        ['nombre' => 'Elden Ring', 'fecha' => '2022-02-25', 'esrb' => 'M', 'desarrollador' => 'FromSoftware', 'generos' => ['RPG', 'Acción', 'Mundo abierto'], 'plataformas' => ['PlayStation 5', 'Xbox Series X|S', 'PC'], 'descripcion' => 'RPG de acción y fantasía ambientado en las Tierras Intermedias.'],
        ['nombre' => 'Dark Souls III', 'fecha' => '2016-04-12', 'esrb' => 'M', 'desarrollador' => 'FromSoftware', 'generos' => ['RPG', 'Acción'], 'plataformas' => ['PlayStation 4', 'Xbox Series X|S', 'PC'], 'descripcion' => 'RPG de acción desafiante en un mundo de fantasía oscura.'],
        ['nombre' => 'Sekiro: Shadows Die Twice', 'fecha' => '2019-03-22', 'esrb' => 'M', 'desarrollador' => 'FromSoftware', 'generos' => ['Acción', 'Aventura'], 'plataformas' => ['PlayStation 4', 'Xbox Series X|S', 'PC'], 'descripcion' => 'Aventura de acción centrada en el combate con espada y el sigilo.'],
        ['nombre' => 'Cyberpunk 2077', 'fecha' => '2020-12-10', 'esrb' => 'M', 'desarrollador' => 'CD Projekt Red', 'generos' => ['RPG', 'Disparos', 'Mundo abierto'], 'plataformas' => ['PlayStation 5', 'Xbox Series X|S', 'PC'], 'descripcion' => 'RPG de mundo abierto ambientado en la ciudad futurista Night City.'],
        ['nombre' => 'The Witcher 3: Wild Hunt', 'fecha' => '2015-05-19', 'esrb' => 'M', 'desarrollador' => 'CD Projekt Red', 'generos' => ['RPG', 'Aventura', 'Mundo abierto'], 'plataformas' => ['PlayStation 5', 'Xbox Series X|S', 'Nintendo Switch', 'PC'], 'descripcion' => 'Aventura de rol de mundo abierto protagonizada por Geralt de Rivia.'],
        ['nombre' => 'Red Dead Redemption 2', 'fecha' => '2018-10-26', 'esrb' => 'M', 'desarrollador' => 'Rockstar Games', 'generos' => ['Acción', 'Aventura', 'Mundo abierto'], 'plataformas' => ['PlayStation 4', 'Xbox Series X|S', 'PC'], 'descripcion' => 'Historia de acción y aventura ambientada en el oeste americano.'],
        ['nombre' => 'Grand Theft Auto V', 'fecha' => '2013-09-17', 'esrb' => 'M', 'desarrollador' => 'Rockstar Games', 'generos' => ['Acción', 'Mundo abierto'], 'plataformas' => ['PlayStation 5', 'PlayStation 4', 'Xbox Series X|S', 'PC'], 'descripcion' => 'Aventura de mundo abierto con tres protagonistas en Los Santos.'],
        ['nombre' => 'God of War Ragnarök', 'fecha' => '2022-11-09', 'esrb' => 'M', 'desarrollador' => 'Santa Monica Studio', 'generos' => ['Acción', 'Aventura'], 'plataformas' => ['PlayStation 5', 'PlayStation 4', 'PC'], 'descripcion' => 'Aventura de acción mitológica protagonizada por Kratos y Atreus.'],
        ['nombre' => 'Marvel’s Spider-Man 2', 'fecha' => '2023-10-20', 'esrb' => 'T', 'desarrollador' => 'Insomniac Games', 'generos' => ['Acción', 'Aventura', 'Mundo abierto'], 'plataformas' => ['PlayStation 5', 'PC'], 'descripcion' => 'Aventura de acción de mundo abierto con Peter Parker y Miles Morales.'],
        ['nombre' => 'Horizon Forbidden West', 'fecha' => '2022-02-18', 'esrb' => 'T', 'desarrollador' => 'Guerrilla Games', 'generos' => ['RPG', 'Acción', 'Aventura'], 'plataformas' => ['PlayStation 5', 'PlayStation 4', 'PC'], 'descripcion' => 'Aloy explora nuevas tierras en una aventura de acción y ciencia ficción.'],
        ['nombre' => 'Ghost of Tsushima Director’s Cut', 'fecha' => '2020-07-17', 'esrb' => 'M', 'desarrollador' => 'Sucker Punch Productions', 'generos' => ['Acción', 'Aventura', 'Mundo abierto'], 'plataformas' => ['PlayStation 5', 'PlayStation 4', 'PC'], 'descripcion' => 'Aventura de acción en el Japón feudal durante la invasión mongola.'],
        ['nombre' => 'Forza Horizon 5', 'fecha' => '2021-11-09', 'esrb' => 'E', 'desarrollador' => 'Playground Games', 'generos' => ['Carreras'], 'plataformas' => ['Xbox Series X|S', 'PC'], 'descripcion' => 'Carreras de mundo abierto en escenarios inspirados en México.'],
        ['nombre' => 'Halo Infinite', 'fecha' => '2021-12-08', 'esrb' => 'T', 'desarrollador' => '343 Industries', 'generos' => ['Disparos', 'Acción'], 'plataformas' => ['Xbox Series X|S', 'PC'], 'descripcion' => 'Shooter de ciencia ficción protagonizado por el Jefe Maestro.'],
        ['nombre' => 'Gears 5', 'fecha' => '2019-09-10', 'esrb' => 'M', 'desarrollador' => 'The Coalition', 'generos' => ['Disparos', 'Acción'], 'plataformas' => ['Xbox Series X|S', 'PC'], 'descripcion' => 'Shooter de acción con campaña y modos cooperativos.'],
        ['nombre' => 'Resident Evil 4', 'fecha' => '2023-03-24', 'esrb' => 'M', 'desarrollador' => 'Capcom', 'generos' => ['Terror', 'Acción'], 'plataformas' => ['PlayStation 5', 'PlayStation 4', 'Xbox Series X|S', 'PC'], 'descripcion' => 'Aventura de supervivencia y terror en una misión de rescate.'],
        ['nombre' => 'Resident Evil Village', 'fecha' => '2021-05-07', 'esrb' => 'M', 'desarrollador' => 'Capcom', 'generos' => ['Terror', 'Acción'], 'plataformas' => ['PlayStation 5', 'PlayStation 4', 'Xbox Series X|S', 'PC'], 'descripcion' => 'Historia de supervivencia y terror en una aldea aislada.'],
        ['nombre' => 'Street Fighter 6', 'fecha' => '2023-06-02', 'esrb' => 'T', 'desarrollador' => 'Capcom', 'generos' => ['Lucha'], 'plataformas' => ['PlayStation 5', 'PlayStation 4', 'Xbox Series X|S', 'PC'], 'descripcion' => 'Juego de lucha con modos competitivos, historia y entrenamiento.'],
        ['nombre' => 'Final Fantasy VII Remake Intergrade', 'fecha' => '2021-06-10', 'esrb' => 'T', 'desarrollador' => 'Square Enix', 'generos' => ['RPG', 'Acción'], 'plataformas' => ['PlayStation 5', 'PC'], 'descripcion' => 'RPG de acción que reimagina la aventura de Cloud en Midgar.'],
        ['nombre' => 'Final Fantasy XVI', 'fecha' => '2023-06-22', 'esrb' => 'M', 'desarrollador' => 'Square Enix', 'generos' => ['RPG', 'Acción'], 'plataformas' => ['PlayStation 5', 'PC'], 'descripcion' => 'RPG de acción y fantasía con combates entre invocaciones.'],
        ['nombre' => 'Baldur’s Gate 3', 'fecha' => '2023-08-03', 'esrb' => 'M', 'desarrollador' => 'Larian Studios', 'generos' => ['RPG', 'Estrategia'], 'plataformas' => ['PlayStation 5', 'Xbox Series X|S', 'PC'], 'descripcion' => 'RPG por turnos basado en el universo de Dungeons & Dragons.'],
        ['nombre' => 'Hogwarts Legacy', 'fecha' => '2023-02-10', 'esrb' => 'T', 'desarrollador' => 'Avalanche Software', 'generos' => ['RPG', 'Aventura', 'Mundo abierto'], 'plataformas' => ['PlayStation 5', 'PlayStation 4', 'Xbox Series X|S', 'Nintendo Switch', 'PC'], 'descripcion' => 'RPG de acción ambientado en el mundo mágico de Hogwarts.'],
        ['nombre' => 'Mortal Kombat 1', 'fecha' => '2023-09-19', 'esrb' => 'M', 'desarrollador' => 'NetherRealm Studios', 'generos' => ['Lucha', 'Acción'], 'plataformas' => ['PlayStation 5', 'Xbox Series X|S', 'PC'], 'descripcion' => 'Juego de lucha con una nueva historia y sistema de asistentes.'],
        ['nombre' => 'Hollow Knight', 'fecha' => '2017-02-24', 'esrb' => 'E10+', 'desarrollador' => 'Team Cherry', 'generos' => ['Acción', 'Aventura', 'Plataformas', 'Metroidvania'], 'plataformas' => ['PlayStation 4', 'Nintendo Switch', 'PC'], 'descripcion' => 'Aventura de acción dibujada a mano por el reino subterráneo de Hallownest.'],
        ['nombre' => 'Hollow Knight: Silksong', 'fecha' => '2025-09-04', 'esrb' => 'E10+', 'desarrollador' => 'Team Cherry', 'generos' => ['Acción', 'Aventura', 'Plataformas', 'Metroidvania'], 'plataformas' => ['PlayStation 5', 'Xbox Series X|S', 'Nintendo Switch', 'PC'], 'descripcion' => 'Aventura de acción protagonizada por Hornet en el reino de Pharloom.'],
        ['nombre' => 'Dead Cells', 'fecha' => '2018-08-06', 'esrb' => 'T', 'desarrollador' => 'Motion Twin', 'generos' => ['Acción', 'Aventura', 'Plataformas', 'Roguelike', 'Metroidvania'], 'plataformas' => ['Nintendo Switch', 'PC'], 'descripcion' => 'Roguelite de acción y plataformas con niveles cambiantes, combate rápido y progresión entre intentos.'],
        ['nombre' => 'The Legend of Zelda: Ocarina of Time', 'fecha' => '2026-11-05', 'esrb' => 'T', 'desarrollador' => 'Nintendo EPD', 'generos' => ['Acción', 'Aventura'], 'plataformas' => ['Nintendo Switch 2'], 'descripcion' => 'Remake de la aventura clásica de Link, reconstruida para Nintendo Switch 2 con visuales renovados, escenas con voces y música orquestal.'],
        ['nombre' => 'Grand Theft Auto VI', 'fecha' => '2026-11-19', 'esrb' => 'M', 'desarrollador' => 'Rockstar Games', 'generos' => ['Acción', 'Aventura', 'Mundo abierto'], 'plataformas' => ['PlayStation 5', 'Xbox Series X|S'], 'descripcion' => 'Aventura de mundo abierto protagonizada por Jason y Lucia en el estado de Leonida.'],
    ];

    public function run(): void
    {
        $portadas = [
            'Grand Theft Auto VI' => 'juegos/gta-vi/portada.webp',
            'Hollow Knight: Silksong' => 'juegos/silksong/portada.jpg',
            'The Legend of Zelda: Ocarina of Time' => 'juegos/ocarina-of-time/portada.jpg',
            'The Legend of Zelda: Tears of the Kingdom' => 'juegos/zelda-totk/portada.jpg',
            'Elden Ring' => 'juegos/elden-ring/portada.avif',
            'God of War Ragnarök' => 'juegos/god-of-war-ragnarok/portada.avif',
            'Cyberpunk 2077' => 'juegos/cyberpunk-2077/portada.jpg',
        ];

        $trailers = [
            'Grand Theft Auto VI' => 'https://www.youtube.com/watch?v=QdBZY2fkU-0',
            'Hollow Knight: Silksong' => 'https://www.youtube.com/watch?v=6XGeJwsUP9c',
            'The Legend of Zelda: Ocarina of Time' => 'https://www.youtube.com/watch?v=8v8eDMh1o3g',
            'The Legend of Zelda: Tears of the Kingdom' => 'https://www.youtube.com/watch?v=uHGShqcAHlQ',
            'Elden Ring' => 'https://www.youtube.com/watch?v=qqiC88f9ogU',
            'God of War Ragnarök' => 'https://www.youtube.com/watch?v=EE-4GvjKcfs',
        ];

        foreach (self::GAMES as $game) {
            $ratingId = DB::table('clasificaciones_esrb')->where('codigo', $game['esrb'])->value('id');

            DB::table('videojuegos')->updateOrInsert(
                ['nombre' => $game['nombre']],
                [
                    'descripcion' => $game['descripcion'],
                    'portada' => $portadas[$game['nombre']] ?? null,
                    'trailer' => $trailers[$game['nombre']] ?? null,
                    'requisitos_tecnicos' => in_array('PC', $game['plataformas'], true)
                        ? (self::REQUISITOS_PC[$game['nombre']] ?? null)
                        : null,
                    'fecha_lanzamiento' => $game['fecha'],
                    'es_preventa' => 0,
                    'clasificacion_esrb_id' => $ratingId,
                    'activo' => 1,
                ],
            );

            $videojuegoId = DB::table('videojuegos')->where('nombre', $game['nombre'])->value('id');
            $desarrolladorId = DB::table('desarrolladores')->where('nombre', $game['desarrollador'])->value('id');
            DB::table('videojuego_desarrollador')->updateOrInsert(
                ['videojuego_id' => $videojuegoId, 'desarrollador_id' => $desarrolladorId],
                [],
            );

            foreach ($game['generos'] as $genero) {
                $generoId = DB::table('generos')->where('nombre', $genero)->value('id');
                DB::table('videojuego_genero')->updateOrInsert(
                    ['videojuego_id' => $videojuegoId, 'genero_id' => $generoId],
                    [],
                );
            }

            foreach ($game['plataformas'] as $plataforma) {
                $plataformaId = DB::table('plataformas')->where('nombre', $plataforma)->value('id');
                DB::table('videojuego_plataforma')->updateOrInsert(
                    ['videojuego_id' => $videojuegoId, 'plataforma_id' => $plataformaId],
                    [],
                );
            }
        }

        $this->call(VideojuegoMediaSeeder::class);
    }
}
