<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public const CLIENTES = [
        'ana.garcia@gamingstore.hn' => ['name' => 'Ana García', 'gamertag' => 'AnaPixel'],
        'luis.martinez@gamingstore.hn' => ['name' => 'Luis Martínez', 'gamertag' => 'LuchoQuest'],
        'maria.lopez@gamingstore.hn' => ['name' => 'María López', 'gamertag' => 'MariMoon'],
        'carlos.hernandez@gamingstore.hn' => ['name' => 'Carlos Hernández', 'gamertag' => 'CarlosDrift'],
        'sofia.rodriguez@gamingstore.hn' => ['name' => 'Sofía Rodríguez', 'gamertag' => 'SofiNova'],
        'jose.mejia@gamingstore.hn' => ['name' => 'José Mejía', 'gamertag' => 'PepeRacer'],
        'valeria.flores@gamingstore.hn' => ['name' => 'Valeria Flores', 'gamertag' => 'ValeSky'],
        'diego.rivera@gamingstore.hn' => ['name' => 'Diego Rivera', 'gamertag' => 'DiegoBlade'],
        'camila.sanchez@gamingstore.hn' => ['name' => 'Camila Sánchez', 'gamertag' => 'CamiSpark'],
        'daniel.cruz@gamingstore.hn' => ['name' => 'Daniel Cruz', 'gamertag' => 'DaniWolf'],
        'lucia.gomez@gamingstore.hn' => ['name' => 'Lucía Gómez', 'gamertag' => 'LuciStar'],
        'andres.ramos@gamingstore.hn' => ['name' => 'Andrés Ramos', 'gamertag' => 'AndresForge'],
        'isabella.torres@gamingstore.hn' => ['name' => 'Isabella Torres', 'gamertag' => 'IsaStorm'],
        'miguel.reyes@gamingstore.hn' => ['name' => 'Miguel Reyes', 'gamertag' => 'MigueHunter'],
        'paula.castillo@gamingstore.hn' => ['name' => 'Paula Castillo', 'gamertag' => 'PauLeaf'],
        'david.aguilar@gamingstore.hn' => ['name' => 'David Aguilar', 'gamertag' => 'DavidKnight'],
        'gabriela.molina@gamingstore.hn' => ['name' => 'Gabriela Molina', 'gamertag' => 'GabyFox'],
        'fernando.castro@gamingstore.hn' => ['name' => 'Fernando Castro', 'gamertag' => 'FerRocket'],
        'natalia.pineda@gamingstore.hn' => ['name' => 'Natalia Pineda', 'gamertag' => 'NatiAurora'],
        'javier.alvarado@gamingstore.hn' => ['name' => 'Javier Alvarado', 'gamertag' => 'JaviFalcon'],
    ];

    public const OPERADORES = [
        'andrea.nunez@gamingstore.hn' => ['name' => 'Andrea Núñez', 'gamertag' => 'AndreaLuna'],
        'roberto.diaz@gamingstore.hn' => ['name' => 'Roberto Díaz', 'gamertag' => 'RobertBolt'],
        'monica.zelaya@gamingstore.hn' => ['name' => 'Mónica Zelaya', 'gamertag' => 'MoniComet'],
        'oscar.fuentes@gamingstore.hn' => ['name' => 'Óscar Fuentes', 'gamertag' => 'OscarTitan'],
        'patricia.lara@gamingstore.hn' => ['name' => 'Patricia Lara', 'gamertag' => 'PatyFlame'],
        'hector.figueroa@gamingstore.hn' => ['name' => 'Héctor Figueroa', 'gamertag' => 'HectorAtlas'],
        'carolina.paz@gamingstore.hn' => ['name' => 'Carolina Paz', 'gamertag' => 'CaroCoral'],
        'mario.espinoza@gamingstore.hn' => ['name' => 'Mario Espinoza', 'gamertag' => 'MarioRift'],
        'silvia.amador@gamingstore.hn' => ['name' => 'Silvia Amador', 'gamertag' => 'SilviOpal'],
        'ricardo.bonilla@gamingstore.hn' => ['name' => 'Ricardo Bonilla', 'gamertag' => 'RickyCobalt'],
        'diana.caceres@gamingstore.hn' => ['name' => 'Diana Cáceres', 'gamertag' => 'DianaIris'],
        'pablo.varela@gamingstore.hn' => ['name' => 'Pablo Varela', 'gamertag' => 'PabloVortex'],
        'veronica.matute@gamingstore.hn' => ['name' => 'Verónica Matute', 'gamertag' => 'VeroRuby'],
        'eduardo.salgado@gamingstore.hn' => ['name' => 'Eduardo Salgado', 'gamertag' => 'EduPhoenix'],
        'alejandra.arias@gamingstore.hn' => ['name' => 'Alejandra Arias', 'gamertag' => 'AleNebula'],
        'manuel.orellana@gamingstore.hn' => ['name' => 'Manuel Orellana', 'gamertag' => 'ManuFrost'],
        'daniela.rosales@gamingstore.hn' => ['name' => 'Daniela Rosales', 'gamertag' => 'DaniJade'],
        'felipe.portillo@gamingstore.hn' => ['name' => 'Felipe Portillo', 'gamertag' => 'PipeNimbus'],
        'rosa.santos@gamingstore.hn' => ['name' => 'Rosa Santos', 'gamertag' => 'RosaAmber'],
        'sergio.mendoza@gamingstore.hn' => ['name' => 'Sergio Mendoza', 'gamertag' => 'SergioOrbit'],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $personas = [
            'cliente' => self::CLIENTES,
            'operador' => self::OPERADORES,
        ];
        $password = Hash::make('Gaming12345');

        foreach ($personas as $rol => $nombres) {
            $role = Role::where('nombre', $rol)->firstOrFail();
            $indice = 1;

            foreach ($nombres as $correo => $persona) {
                $numero = str_pad($indice, 2, '0', STR_PAD_LEFT);
                $usuario = User::firstOrCreate(['email' => $correo], [
                    'name' => $persona['name'],
                    'gamertag' => $persona['gamertag'],
                    'telefono' => ($rol === 'cliente' ? '9774-' : '8842-').(3100 + $indice * 17),
                    'fecha_nacimiento' => '1995-01-'.$numero,
                    'password' => $password,
                ]);

                $usuario->roles()->syncWithoutDetaching([$role->id]);
                $indice++;
            }
        }
    }
}
