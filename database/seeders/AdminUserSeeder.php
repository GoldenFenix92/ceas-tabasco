<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::where('name', 'Super Administrador')->first();

        User::create([
            'name' => 'Administrador',
            'email' => config('app.admin_email'),
            'password' => Hash::make(config('app.default_password')),
            'enabled' => true,
            'role_id' => $superAdminRole?->id,
            'role_level' => 5,
        ]);
    }
}
