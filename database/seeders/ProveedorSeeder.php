<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProveedorSeeder extends Seeder
{
    public function run(): void
    {
        $proveedores = [
            ['nombre' => 'Distribuidora Pixel HN', 'rtn' => '08011999123457', 'contacto' => 'Raúl Espinoza', 'telefono' => '2234-1001', 'correo' => 'raul.espinoza@gamingstore.hn'],
            ['nombre' => 'Importaciones Nova', 'rtn' => '08011999123458', 'contacto' => 'Elena Duarte', 'telefono' => '2234-1002', 'correo' => 'elena.duarte@gamingstore.hn'],
            ['nombre' => 'Suministros GameHub', 'rtn' => '08011999123459', 'contacto' => 'Marco Valenzuela', 'telefono' => '2234-1003', 'correo' => 'marco.valenzuela@gamingstore.hn'],
        ];

        $otrosProveedores = [
            'Distribuciones Horizonte' => 'Esteban Rivas',
            'Importadora del Valle' => 'Claudia Barahona',
            'Comercial Zona Gamer' => 'Iván Perdomo',
            'Suministros del Norte' => 'Teresa Montoya',
            'Distribuidora Punto Digital' => 'Gustavo Enamorado',
            'Mayorista Mundo PC' => 'Lorena Suazo',
            'Comercial La Central' => 'Alberto Murillo',
            'Importaciones del Sur' => 'Cecilia Velásquez',
            'Distribuciones Nivel Uno' => 'Armando Solís',
            'Tecnología del Caribe' => 'Julia Canales',
            'Suministros Nueva Era' => 'Víctor Godoy',
            'Distribuidora Ruta Gamer' => 'Irene Zavala',
            'Comercial Conexión' => 'Nelson Acosta',
            'Importadora Puente Digital' => 'Martha Caballero',
            'Suministros Alta Resolución' => 'René Amaya',
            'Distribuciones Control Total' => 'Beatriz Escoto',
            'Mayorista Pantalla Azul' => 'Arturo Cerrato',
        ];

        $indice = 4;
        foreach ($otrosProveedores as $nombre => $contacto) {
            $numero = str_pad($indice, 4, '0', STR_PAD_LEFT);
            $proveedores[] = [
                'nombre' => $nombre,
                'rtn' => '0801202601'.$numero,
                'contacto' => $contacto,
                'telefono' => '2235-'.$numero,
                'correo' => Str::slug($contacto, '.').'@gamingstore.hn',
            ];
            $indice++;
        }

        $direcciones = [
            'Colonia Kennedy, avenida Los Pinos, Tegucigalpa',
            'Barrio Guamilito, 6 avenida, San Pedro Sula',
            'Barrio El Centro, avenida República, La Ceiba',
        ];

        foreach ($proveedores as $indice => $proveedor) {
            DB::table('proveedores')->updateOrInsert(
                ['nombre' => $proveedor['nombre']],
                [...$proveedor, 'direccion' => $direcciones[$indice % count($direcciones)].', oficina '.($indice + 3), 'activo' => 1, 'created_at' => now(), 'updated_at' => now()],
            );
        }
    }
}
