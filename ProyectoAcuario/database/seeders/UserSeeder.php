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
        User::create([
            'name' => 'Administrador Acuario',
            'email' => 'admin@acuario.com',
            'password' => bcrypt('password123'), 
            'role' => 'admin',
        ]);
        
        User::create([
            'name' => 'Soporte Staff',
            'email' => 'staff@acuario.com',
            'password' => bcrypt('password123'),
            'role' => 'staff',
        ]);
    }
}