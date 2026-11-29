<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SucursalSeeder extends Seeder
{
    public function run(): void
    {
        $tiendaId = DB::table('tiendas')->where('RTN', '08011999123456')->value('id');

        $sucursales = [
            ['ciudad' => 'Tegucigalpa', 'nombre' => 'GamingStore Tegucigalpa'],
            ['ciudad' => 'San Pedro Sula', 'nombre' => 'GamingStore San Pedro Sula'],
            ['ciudad' => 'La Ceiba', 'nombre' => 'GamingStore La Ceiba'],
        ];

        foreach ($sucursales as $sucursal) {
            $direccionId = DB::table('direcciones')
                ->where('ciudad', $sucursal['ciudad'])
                ->value('id');

            DB::table('sucursales')->updateOrInsert(
                ['tienda_id' => $tiendaId, 'nombre' => $sucursal['nombre']],
                ['direccion_id' => $direccionId, 'telefono' => null, 'activo' => 1],
            );
        }

        $tiendas = DB::table('tiendas')->whereIn('nombre_tienda', array_keys(DireccionSeeder::LOCALES))->orderBy('id')->get();

        foreach ($tiendas as $tienda) {
            $direccion = DireccionSeeder::LOCALES[$tienda->nombre_tienda];
            $direccionId = DB::table('direcciones')->where('ciudad', $direccion['ciudad'])->where('calle', $direccion['calle'])->value('id');

            DB::table('sucursales')->updateOrInsert(
                ['tienda_id' => $tienda->id, 'nombre' => $tienda->nombre_tienda.' - Principal'],
                ['direccion_id' => $direccionId, 'telefono' => $tienda->telefono, 'activo' => 1],
            );
        }
    }
}
