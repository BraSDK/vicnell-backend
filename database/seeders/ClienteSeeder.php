<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cliente;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cliente::create([
            'razon_social' => 'TERMINAL PESQUERO',
            'ruc' => '20123456789',
            'nombre_contacto' => 'Srta. Brenda Alzamora',
            'correo' => 'contacto@terminalpesquero.com',
            'telefono' => '987654321',
            'direccion' => 'Av. Muelle 123, Callao'
        ]);

        Cliente::create([
            'razon_social' => 'INYECTOPLAST S.A.',
            'ruc' => '20987654321',
            'nombre_contacto' => 'Sr. Marcel Maccagno',
            'correo' => 'maccagno@inyectoplast.com',
            'telefono' => '912345678',
            'direccion' => 'Jr. Los Plásticos 456, Ate'
        ]);
    }
}
