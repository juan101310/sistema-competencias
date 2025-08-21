<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            'nombre' => 'Administrador',
            'descripcion' => 'Control total del sistema'
        ]);

        Role::create([
            'nombre' => 'Director',
            'descripcion' => 'Director de semillero'
        ]);

        Role::create([
            'nombre' => 'Estudiante',
            'descripcion' => 'Integrante de semillero'
        ]);
    }
}