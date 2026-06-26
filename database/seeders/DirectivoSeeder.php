<?php

namespace Database\Seeders;

use App\Models\Directivo;
use Illuminate\Database\Seeder;

class DirectivoSeeder extends Seeder
{
    public function run(): void
    {
        $directivos = [
            ['nombres' => 'JOSÉ MANUEL', 'apellidos' => 'RODRÍGUEZ SÁNCHEZ', 'cargo' => 'DIRECTOR GENERAL', 'unidad' => 'U-001'],
            ['nombres' => 'ANA LAURA', 'apellidos' => 'GONZÁLEZ MARTÍNEZ', 'cargo' => 'SUBDIRECTORA DE OPERACIÓN', 'unidad' => 'U-002'],
            ['nombres' => 'MIGUEL ÁNGEL', 'apellidos' => 'HERNÁNDEZ DÍAZ', 'cargo' => 'SUBDIRECTOR DE MANTENIMIENTO', 'unidad' => 'U-003'],
        ];

        foreach ($directivos as $directivo) {
            Directivo::firstOrCreate(
                ['nombres' => $directivo['nombres'], 'apellidos' => $directivo['apellidos']],
                $directivo
            );
        }
    }
}
