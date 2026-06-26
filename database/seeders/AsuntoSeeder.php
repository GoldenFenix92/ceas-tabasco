<?php

namespace Database\Seeders;

use App\Models\Asunto;
use Illuminate\Database\Seeder;

class AsuntoSeeder extends Seeder
{
    public function run(): void
    {
        $asuntos = [
            ['nombre' => 'SOLICITUD DE INFORMACIÓN', 'orden' => 1],
            ['nombre' => 'OFICIO DE COMISIÓN', 'orden' => 2],
            ['nombre' => 'SOLICITUD DE MANTENIMIENTO', 'orden' => 3],
            ['nombre' => 'SOLICITUD DE COMBUSTIBLE', 'orden' => 4],
            ['nombre' => 'REPORTE DE ACTIVIDADES', 'orden' => 5],
            ['nombre' => 'SOLICITUD DE MATERIALES', 'orden' => 6],
            ['nombre' => 'INFORME MENSUAL', 'orden' => 7],
            ['nombre' => 'SOLICITUD DE PASE DE SALIDA', 'orden' => 8],
            ['nombre' => 'SOLICITUD DE VACACIONES', 'orden' => 9],
            ['nombre' => 'NOTIFICACIÓN', 'orden' => 10],
        ];

        foreach ($asuntos as $asunto) {
            Asunto::firstOrCreate(
                ['nombre' => $asunto['nombre']],
                $asunto
            );
        }
    }
}
