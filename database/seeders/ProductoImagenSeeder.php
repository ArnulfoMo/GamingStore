<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoImagenSeeder extends Seeder
{
    private const IMAGENES = [
        'Memoria / Disco duro SSD M2 de 500 GB Kingston' => 'productos/catalogo/ssd-500gb-m2.png',
        'Memoria / Disco duro interno SSD de 240 GB Kingston' => 'productos/catalogo/ssd-240gb.jpg',
        'Memoria / Disco duro interno SSD de 480 GB Kingston' => 'productos/catalogo/ssd-480gb.jpg',
        'Mouse Gaming PRO Logitech' => 'productos/catalogo/mouse-logitech-g-pro.png',
        'XBOX Control Inalambrico Carbon Black Microsoft' => 'productos/catalogo/control-xbox-carbon-black.jpg',
        'PS5 Control DualSense Negro Sony' => 'productos/catalogo/control-dualsense-negro.jpg',
    ];

    public function run(): void
    {
        foreach (self::IMAGENES as $nombre => $imagen) {
            if (is_file(public_path($imagen))) {
                DB::table('productos')->where('nombre', $nombre)->update(['imagen' => $imagen]);
            }
        }
    }
}
