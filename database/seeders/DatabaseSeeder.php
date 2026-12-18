<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Rol;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // 1. Roles principales del taller de imprenta Vicnell
        $rolAdmin = Rol::create([
            'nombre' => 'Administrador',
            'descripcion' => 'Acceso total al sistema, usuarios, catálogos y configuración',
        ]);

        $rolVentas = Rol::create([
            'nombre' => 'Vendedor',
            'descripcion' => 'Gestión de clientes, catálogo de materiales y emisión de cotizaciones',
        ]);

        $rolProduccion = Rol::create([
            'nombre' => 'Producción',
            'descripcion' => 'Control de órdenes de trabajo (OT), planos de corte e inventario',
        ]);

        // 2. Usuario Administrador inicial
        User::create([
            'name' => 'Admin Vicnell',
            'email' => 'admin@vicnell.com',
            'password' => Hash::make('12345678'),
            'rol_id' => $rolAdmin->id,
        ]);
    }
}
