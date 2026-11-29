<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            UserSeeder::class,
            TiendaSeeder::class,
            DireccionSeeder::class,
            UsuarioDireccionSeeder::class,
            SucursalSeeder::class,
            EstanteriaSeeder::class,
            EmpleadoSeeder::class,
            PlataformaSeeder::class,
            GeneroSeeder::class,
            ClasificacionEsrbSeeder::class,
            DesarrolladorSeeder::class,
            CategoriaSeeder::class,
            ProveedorSeeder::class,
            EmpresaEnvioSeeder::class,
            MetodoPagoSeeder::class,
            VideojuegoSeeder::class,
            ProductoSeeder::class,
            ConsolaSeeder::class,
            EdicionSeeder::class,
            ProductoVarianteSeeder::class,
            PromocionSeeder::class,
            CompraSeeder::class,
            VentaSeeder::class,
            PagoSeeder::class,
            InventarioSeeder::class,
            ClaveDigitalSeeder::class,
            CarritoSeeder::class,
            ListaDeseoSeeder::class,
            RangoFacturacionSeeder::class,
            FacturaSeeder::class,
            EnvioSeeder::class,
        ]);
    }
}
