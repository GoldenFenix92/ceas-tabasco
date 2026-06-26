<?php

namespace Database\Seeders;

use App\Models\Turnado;
use Illuminate\Database\Seeder;

class TurnadoSeeder extends Seeder
{
    public function run(): void
    {
        $turnados = [
            ['nombre' => 'DIRECCIÓN GENERAL', 'orden' => 1],
            ['nombre' => 'SUBDIRECCIÓN GENERAL DE OPERACIÓN Y MANTENIMIENTO', 'orden' => 2],
            ['nombre' => 'SUBDIRECCIÓN DE MANTENIMIENTO A SISTEMAS DE AGUA POTABLE', 'orden' => 3],
            ['nombre' => 'SUBDIRECCIÓN DE SISTEMAS MUNICIPALES Y ATENCIÓN RURAL', 'orden' => 4],
            ['nombre' => 'SUBDIRECCIÓN DE CONTROL DE CALIDAD DEL AGUA', 'orden' => 5],
            ['nombre' => 'SUBDIRECCIÓN DE MANTENIMIENTO ELECTROMECÁNICO', 'orden' => 6],
            ['nombre' => 'DEPARTAMENTO DE APOYO TÉCNICO', 'orden' => 7],
            ['nombre' => 'DEPARTAMENTO DE APOYO OPERATIVO', 'orden' => 8],
            ['nombre' => 'DEPARTAMENTO DE ENLACE ADMINISTRATIVO', 'orden' => 9],
            ['nombre' => 'DEPARTAMENTO DE REPARACIÓN DE EQUIPOS', 'orden' => 10],
            ['nombre' => 'ARCHIVO', 'orden' => 11],
            ['nombre' => 'OTROS', 'orden' => 12],
        ];

        foreach ($turnados as $turnado) {
            Turnado::firstOrCreate(
                ['nombre' => $turnado['nombre']],
                $turnado
            );
        }
    }
}
