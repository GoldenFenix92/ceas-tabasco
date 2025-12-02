<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario de prueba (deshabilitado)
        User::create([
            'name' => 'Usuario',
            'email' => 'usuario@submsap.com',
            'password' => Hash::make('CEAS.DOMCCA'),
            'enabled' => false,
        ]);
    }
}
