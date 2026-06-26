<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AdminUserSeeder::class,
            PermissionSeeder::class,
            TestUserSeeder::class,
            AreaSolicitanteSeeder::class,
            TurnadoSeeder::class,
            RemitenteSeeder::class,
            DestinatarioSeeder::class,
            AsuntoSeeder::class,
            UnidadSeeder::class,
            ChoferSeeder::class,
            DirectivoSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
