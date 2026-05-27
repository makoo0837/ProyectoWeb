<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// 1. EL "USE" DEL MODELO DEBE IR AQUÍ ARRIBA (Fuera de la clase)
use App\Models\User; 

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 2. Aquí adentro va tu código para crear los usuarios
        User::firstOrCreate(
            ['email' => 'admin@acuario.com'],
            ['name' => 'Administrador Acuario', 'password' => bcrypt('password123'), 'role' => 'admin']
        );

        User::firstOrCreate(
            ['email' => 'staff@acuario.com'],
            ['name' => 'Soporte Staff', 'password' => bcrypt('password123'), 'role' => 'staff']
        );
    }
}