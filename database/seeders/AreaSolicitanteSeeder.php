<?php

namespace Database\Seeders;

use App\Models\AreaSolicitante;
use Illuminate\Database\Seeder;

class AreaSolicitanteSeeder extends Seeder
{
    public function run(): void
    {
        AreaSolicitante::create([
            'nombre' => 'SUBDIRECCIÓN GENERAL DE OPERACIÓN Y MANTENIMIENTO',
            'activo' => true,
        ]);
    }
}
