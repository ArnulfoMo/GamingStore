<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DireccionSeeder extends Seeder
{
    public const LOCALES = [
        'GamingStore Norte' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Los Castaños', 'calle' => 'Bulevar del Norte, local 12', 'referencia' => 'Segundo nivel, junto al estacionamiento.'],
        'GamingStore Sur' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'Barrio Guamilito', 'calle' => '3 avenida, local 18', 'referencia' => 'Esquina frente a la farmacia.'],
        'GamingStore Oriente' => ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'El Sauce', 'calle' => 'Avenida del Sauce, local 7', 'referencia' => 'Entrada principal del edificio azul.'],
        'GamingStore Occidente' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Las Hadas', 'calle' => 'Avenida Las Hadas, local 22', 'referencia' => 'Primer nivel, al lado de la cafetería.'],
        'GamingStore Valle' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'Barrio Río de Piedras', 'calle' => '10 calle, local 16', 'referencia' => 'Edificio de dos niveles, puerta de vidrio.'],
        'GamingStore Sierra' => ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'La Merced', 'calle' => 'Calle de la Merced, local 9', 'referencia' => 'Frente a la plaza del barrio.'],
        'GamingStore Costa' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'El Trapiche', 'calle' => 'Bulevar El Trapiche, local 14', 'referencia' => 'Acceso por la entrada del estacionamiento.'],
        'GamingStore Plaza' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'Barrio Los Andes', 'calle' => '5 avenida, local 24', 'referencia' => 'Primer piso, junto a las escaleras.'],
        'GamingStore Universitaria' => ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'Los Maestros', 'calle' => 'Avenida Los Maestros, local 11', 'referencia' => 'A un costado de la librería.'],
        'GamingStore Jardines' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Los Robles', 'calle' => 'Calle Los Robles, local 6', 'referencia' => 'Planta baja, frente al jardín.'],
        'GamingStore Alameda' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'Colonia Trejo', 'calle' => '8 calle, local 31', 'referencia' => 'Entrada por la calle lateral.'],
        'GamingStore Miraflores' => ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'Alvarado', 'calle' => 'Avenida Alvarado, local 15', 'referencia' => 'Edificio blanco, primera planta.'],
        'GamingStore Las Palmas' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Miraflores', 'calle' => 'Avenida Miraflores, local 28', 'referencia' => 'Segundo local después del supermercado.'],
        'GamingStore El Bosque' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'El Roble', 'calle' => 'Calle El Roble, local 8', 'referencia' => 'Frente al estacionamiento del centro comercial.'],
        'GamingStore Los Pinos' => ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'Solares Nuevos', 'calle' => 'Calle Los Solares, local 19', 'referencia' => 'Puerta de vidrio junto a la panadería.'],
        'GamingStore La Fuente' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Alameda', 'calle' => 'Calle Alameda, local 25', 'referencia' => 'Segundo nivel, acceso por escaleras.'],
        'GamingStore El Portal' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'Las Acacias', 'calle' => 'Avenida Las Acacias, local 13', 'referencia' => 'Esquina contigua a la parada de autobuses.'],
        'GamingStore Las Torres' => ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'Barrio La Isla', 'calle' => 'Calle La Isla, local 21', 'referencia' => 'Primer nivel del edificio de ladrillo.'],
        'GamingStore Los Robles' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Hato de Enmedio', 'calle' => 'Avenida del Hato, local 17', 'referencia' => 'Frente a la plaza comercial.'],
    ];

    public const CLIENTES = [
        'ana.garcia@gamingstore.hn' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Lomas del Guijarro', 'calle' => 'Calle Los Cedros, casa 18', 'referencia' => 'Casa blanca, portón azul.'],
        'luis.martinez@gamingstore.hn' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'Colonia Trejo', 'calle' => '7 calle, casa 42', 'referencia' => 'Casa de esquina, muro de piedra.'],
        'maria.lopez@gamingstore.hn' => ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'El Sauce', 'calle' => 'Calle Las Flores, casa 11', 'referencia' => 'Portón negro frente al parque.'],
        'carlos.hernandez@gamingstore.hn' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Miraflores', 'calle' => 'Calle Las Orquídeas, casa 27', 'referencia' => 'Casa amarilla con jardín.'],
        'sofia.rodriguez@gamingstore.hn' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'Barrio Los Andes', 'calle' => '4 avenida, casa 16', 'referencia' => 'Entrada lateral junto a la pulpería.'],
        'jose.mejia@gamingstore.hn' => ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'La Merced', 'calle' => 'Calle Los Almendros, casa 8', 'referencia' => 'Casa verde, frente a la cancha.'],
        'valeria.flores@gamingstore.hn' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'El Trapiche', 'calle' => 'Calle El Pinar, casa 33', 'referencia' => 'Residencia de dos niveles, portón gris.'],
        'diego.rivera@gamingstore.hn' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'Barrio Río de Piedras', 'calle' => '11 calle, casa 25', 'referencia' => 'Casa de esquina junto a la panadería.'],
        'camila.sanchez@gamingstore.hn' => ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'Los Maestros', 'calle' => 'Avenida Las Palmeras, casa 14', 'referencia' => 'Casa azul con cerca blanca.'],
        'daniel.cruz@gamingstore.hn' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Las Hadas', 'calle' => 'Calle Las Hortensias, casa 21', 'referencia' => 'Portón de madera, frente a la iglesia.'],
        'lucia.gomez@gamingstore.hn' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'Las Acacias', 'calle' => 'Calle Los Geranios, casa 35', 'referencia' => 'Casa rosada con dos ventanas al frente.'],
        'andres.ramos@gamingstore.hn' => ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'Alvarado', 'calle' => 'Avenida Los Laureles, casa 6', 'referencia' => 'Segunda casa después de la farmacia.'],
        'isabella.torres@gamingstore.hn' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Los Robles', 'calle' => 'Calle Los Eucaliptos, casa 29', 'referencia' => 'Casa de dos plantas, fachada blanca.'],
        'miguel.reyes@gamingstore.hn' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'El Roble', 'calle' => '9 avenida, casa 44', 'referencia' => 'Portón café junto a la tienda.'],
        'paula.castillo@gamingstore.hn' => ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'Solares Nuevos', 'calle' => 'Calle Los Mangos, casa 17', 'referencia' => 'Casa crema frente a la escuela.'],
        'david.aguilar@gamingstore.hn' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Alameda', 'calle' => 'Calle Las Camelias, casa 12', 'referencia' => 'Portón verde y muro de ladrillo.'],
        'gabriela.molina@gamingstore.hn' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'Santa Mónica', 'calle' => 'Calle Los Claveles, casa 23', 'referencia' => 'Casa blanca, entrada por la calle lateral.'],
        'fernando.castro@gamingstore.hn' => ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'Barrio La Isla', 'calle' => 'Avenida Los Naranjos, casa 31', 'referencia' => 'Casa celeste, frente al campo de fútbol.'],
        'natalia.pineda@gamingstore.hn' => ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Hato de Enmedio', 'calle' => 'Calle Las Azucenas, casa 26', 'referencia' => 'Casa de esquina con portón negro.'],
        'javier.alvarado@gamingstore.hn' => ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'Colonia Satélite', 'calle' => 'Calle Los Pinos, casa 19', 'referencia' => 'Casa amarilla al lado de la ferretería.'],
    ];

    public function run(): void
    {
        $direcciones = [
            ['departamento' => 'Francisco Morazán', 'ciudad' => 'Tegucigalpa', 'colonia' => 'Palmira', 'calle' => 'Bulevar Morazán', 'referencia' => 'Plaza Central, local 5, entrada junto al banco.'],
            ['departamento' => 'Cortés', 'ciudad' => 'San Pedro Sula', 'colonia' => 'Barrio Río de Piedras', 'calle' => 'Avenida Circunvalación', 'referencia' => 'Edificio Los Arcos, primer nivel, local 2.'],
            ['departamento' => 'Atlántida', 'ciudad' => 'La Ceiba', 'colonia' => 'El Centro', 'calle' => 'Avenida San Isidro', 'referencia' => 'Frente al parque central, local 3.'],
            ...array_values(self::LOCALES),
            ...array_values(self::CLIENTES),
        ];

        foreach ($direcciones as $direccion) {
            DB::table('direcciones')->updateOrInsert(
                ['departamento' => $direccion['departamento'], 'ciudad' => $direccion['ciudad'], 'calle' => $direccion['calle']],
                [...$direccion, 'created_at' => now(), 'updated_at' => now()],
            );
        }

    }
}
