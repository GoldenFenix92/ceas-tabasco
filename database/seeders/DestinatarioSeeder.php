<?php

namespace Database\Seeders;

use App\Models\Destinatario;
use Illuminate\Database\Seeder;

class DestinatarioSeeder extends Seeder
{
    public function run(): void
    {
        $destinatarios = [
            ['nombre' => 'DIRECCIÓN GENERAL', 'orden' => 1],
            ['nombre' => 'SUBDIRECCIÓN GENERAL DE OPERACIÓN Y MANTENIMIENTO', 'orden' => 2],
            ['nombre' => 'SUBDIRECCIÓN DE MANTENIMIENTO A SISTEMAS DE AGUA POTABLE', 'orden' => 3],
            ['nombre' => 'SUBDIRECCIÓN DE SISTEMAS MUNICIPALES Y ATENCIÓN RURAL', 'orden' => 4],
            ['nombre' => 'SUBDIRECCIÓN DE CONTROL DE CALIDAD DEL AGUA', 'orden' => 5],
            ['nombre' => 'SUBDIRECCIÓN DE MANTENIMIENTO ELECTROMECÁNICO', 'orden' => 6],
            ['nombre' => 'SUBDIRECCIÓN DE DESARROLLO INSTITUCIONAL', 'orden' => 7],
            ['nombre' => 'SUBDIRECCIÓN DE ADMINISTRACIÓN', 'orden' => 8],
        ];

        foreach ($destinatarios as $destinatario) {
            Destinatario::firstOrCreate(
                ['nombre' => $destinatario['nombre']],
                $destinatario
            );
        }
    }
}
