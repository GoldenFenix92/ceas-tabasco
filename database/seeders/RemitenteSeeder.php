<?php

namespace Database\Seeders;

use App\Models\Remitente;
use Illuminate\Database\Seeder;

class RemitenteSeeder extends Seeder
{
    public function run(): void
    {
        $remitentes = [
            ['nombre' => 'CONTRALORÍA DEL ESTADO DE TABASCO', 'orden' => 1],
            ['nombre' => 'SECRETARÍA DE ADMINISTRACIÓN', 'orden' => 2],
            ['nombre' => 'SECRETARÍA DE FINANZAS', 'orden' => 3],
            ['nombre' => 'SECRETARÍA DE GOBIERNO', 'orden' => 4],
            ['nombre' => 'SECRETARÍA DE EDUCACIÓN', 'orden' => 5],
            ['nombre' => 'SECRETARÍA DE SALUD', 'orden' => 6],
            ['nombre' => 'SECRETARÍA DE ORDENAMIENTO TERRITORIAL Y OBRAS PÚBLICAS', 'orden' => 7],
            ['nombre' => 'SECRETARÍA DE DESARROLLO ECONÓMICO', 'orden' => 8],
            ['nombre' => 'SECRETARÍA DE ENERGÍA', 'orden' => 9],
            ['nombre' => 'SECRETARÍA DE BIENESTAR', 'orden' => 10],
        ];

        foreach ($remitentes as $remitente) {
            Remitente::firstOrCreate(
                ['nombre' => $remitente['nombre']],
                $remitente
            );
        }
    }
}
