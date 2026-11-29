<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TiendaSeeder extends Seeder
{
    public function run(): void
    {
        $tiendas = [
            'GamingStore Centro', 'GamingStore Norte', 'GamingStore Sur',
            'GamingStore Oriente', 'GamingStore Occidente', 'GamingStore Valle',
            'GamingStore Sierra', 'GamingStore Costa', 'GamingStore Plaza',
            'GamingStore Universitaria', 'GamingStore Jardines', 'GamingStore Alameda',
            'GamingStore Miraflores', 'GamingStore Las Palmas', 'GamingStore El Bosque',
            'GamingStore Los Pinos', 'GamingStore La Fuente', 'GamingStore El Portal',
            'GamingStore Las Torres', 'GamingStore Los Robles',
        ];

        foreach ($tiendas as $indice => $nombre) {
            $numero = str_pad($indice + 1, 4, '0', STR_PAD_LEFT);
            $rtn = $indice === 0 ? '08011999123456' : '0801202600'.$numero;

            DB::table('tiendas')->updateOrInsert(['RTN' => $rtn], [
                'nombre_tienda' => $nombre,
                'telefono' => $indice === 0 ? '2234-5600' : '2234-'.$numero,
                'correo' => $indice === 0 ? 'contacto@gamingstore.hn' : Str::slug($nombre, '.').'@gamingstore.hn',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
