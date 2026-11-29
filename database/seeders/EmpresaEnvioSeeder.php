<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EmpresaEnvioSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('empresas_envio')->where('nombre', 'Cargo Expreso')->doesntExist()) {
            DB::table('empresas_envio')->where('nombre', 'Cargo Express HN')->update(['nombre' => 'Cargo Expreso']);
        }
        if (DB::table('empresas_envio')->where('nombre', 'FedEx')->doesntExist()) {
            DB::table('empresas_envio')->where('nombre', 'Envíos Nacionales')->update(['nombre' => 'FedEx']);
        }

        foreach ([
            ['nombre' => 'Cargo Expreso', 'telefono' => '2264-0024', 'correo' => 'cargo.expreso@gamingstore.hn', 'sitio_web' => 'https://www2.cargoexpreso.com/hn/'],
            ['nombre' => 'FedEx', 'telefono' => '2544-0558', 'correo' => 'fedex@gamingstore.hn', 'sitio_web' => 'https://www.fedex.com/es-hn/home.html'],
            ['nombre' => 'Retiro en sucursal', 'telefono' => null, 'correo' => 'contacto@gamingstore.hn', 'sitio_web' => null],
        ] as $empresa) {
            DB::table('empresas_envio')->updateOrInsert(
                ['nombre' => $empresa['nombre']],
                [...$empresa, 'activo' => 1, 'created_at' => now(), 'updated_at' => now()],
            );
        }

        $empresas = [
            'Mensajería Central', 'Envíos del Valle', 'Paquetería del Norte',
            'Mensajería del Sur', 'Entregas Horizonte', 'Ruta Segura',
            'Envíos La Terminal', 'Paquetería Los Pinos', 'Mensajería El Portal',
            'Entregas del Caribe', 'Ruta Comercial', 'Paquetería La Plaza',
            'Mensajería Las Torres', 'Envíos La Fuente', 'Entregas Los Robles',
            'Paquetería Nueva Ruta', 'Mensajería Las Palmas',
        ];

        foreach ($empresas as $indice => $nombre) {
            $numero = str_pad($indice + 4, 4, '0', STR_PAD_LEFT);
            DB::table('empresas_envio')->updateOrInsert(['nombre' => $nombre], [
                'telefono' => '2236-'.$numero,
                'correo' => Str::slug($nombre, '.').'@gamingstore.hn',
                'sitio_web' => null,
                'activo' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
