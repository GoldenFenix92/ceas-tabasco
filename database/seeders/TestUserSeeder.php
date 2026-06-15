<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    public function run(): void
    {
        $basicRole = Role::where('name', 'Usuario Básico')->first();

        User::create([
            'name' => 'Usuario',
            'email' => config('app.test_user_email'),
            'password' => Hash::make(config('app.default_password')),
            'enabled' => false,
            'role_id' => $basicRole?->id,
            'role_level' => 1,
        ]);
    }
}
