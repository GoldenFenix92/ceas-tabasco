<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Administrador',
                'description' => 'Acceso completo a todas las funcionalidades del sistema',
                'level' => 5,
            ],
            [
                'name' => 'Administrador',
                'description' => 'Acceso a funciones administrativas principales',
                'level' => 4,
            ],
            [
                'name' => 'Supervisor',
                'description' => 'Acceso a supervisión y reportes',
                'level' => 3,
            ],
            [
                'name' => 'Usuario Avanzado',
                'description' => 'Acceso a funciones avanzadas',
                'level' => 2,
            ],
            [
                'name' => 'Usuario Básico',
                'description' => 'Acceso básico al sistema',
                'level' => 1,
            ],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }
    }
}
