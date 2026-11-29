<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PromocionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $variantes = DB::table('producto_variantes')->where('activo', 1)->orderBy('id')->limit(20)->get();
        $promociones = [
            'Semana Gamer', 'Precios de Temporada', 'Especial Fin de Semana',
            'Ahorro de Fin de Año', 'Festival de Videojuegos', 'Oferta Destacada',
            'Selección del Mes', 'Descuento Exclusivo', 'Juega por Menos',
            'Hora de Jugar', 'Nuevas Aventuras', 'Favoritos del Público',
            'Especial de la Comunidad', 'Ofertas de Medianoche', 'Regreso a la Partida',
            'Temporada de Ahorro', 'Puntos de Victoria', 'Maratón de Juegos',
            'Ahorra y Juega', 'Última Partida',
        ];

        foreach ($variantes as $indice => $variante) {
            $nombre = $promociones[$indice];
            $porcentaje = 5 + ($indice % 4) * 5;
            $producto = DB::table('productos')->where('id', $variante->producto_id)->value('nombre');

            DB::table('promociones')->updateOrInsert(['nombre' => $nombre], [
                'descripcion' => 'Ahorra '.$porcentaje.'% en '.$producto.' durante la promoción.',
                'tipo_descuento' => 1,
                'valor_descuento' => $porcentaje,
                'fecha_inicio' => now()->startOfDay(),
                'fecha_fin' => now()->addDays(30)->endOfDay(),
                'activo' => 1,
            ]);

            $promocionId = DB::table('promociones')->where('nombre', $nombre)->value('id');
            DB::table('promocion_productos')->updateOrInsert([
                'promocion_id' => $promocionId,
                'producto_variante_id' => $variante->id,
            ]);
        }
    }
}
