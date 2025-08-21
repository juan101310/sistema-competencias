<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ejecutar el seeder de roles primero
        $this->call(RoleSeeder::class);

        // Crear usuario administrador
        User::create([
            'name' => 'Admin',
            'cedula' => '12345678',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id' => 1, // Rol de Administrador
        ]);

        // Crear usuario director
        User::create([
            'name' => 'Director',
            'cedula' => '87654321',
            'email' => 'director@example.com',
            'password' => Hash::make('password'),
            'role_id' => 2, // Rol de Director
        ]);

        // Crear usuario estudiante
        User::create([
            'name' => 'Estudiante',
            'cedula' => '11223344',
            'email' => 'estudiante@example.com',
            'password' => Hash::make('password'),
            'role_id' => 3, // Rol de Estudiante
        ]);
    }
}
