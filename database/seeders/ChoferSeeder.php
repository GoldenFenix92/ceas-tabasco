<?php

namespace Database\Seeders;

use App\Models\Chofer;
use Illuminate\Database\Seeder;

class ChoferSeeder extends Seeder
{
    public function run(): void
    {
        $choferes = [
            ['nombres' => 'JUAN CARLOS', 'apellidos' => 'PÉREZ GARCÍA', 'cargo' => 'CHOFER', 'unidad' => 'U-001'],
            ['nombres' => 'MARÍA ELENA', 'apellidos' => 'LÓPEZ HERNÁNDEZ', 'cargo' => 'CHOFER', 'unidad' => 'U-002'],
            ['nombres' => 'PEDRO ANTONIO', 'apellidos' => 'MARTÍNEZ CRUZ', 'cargo' => 'CHOFER', 'unidad' => 'U-003'],
        ];

        foreach ($choferes as $chofer) {
            Chofer::firstOrCreate(
                ['nombres' => $chofer['nombres'], 'apellidos' => $chofer['apellidos']],
                $chofer
            );
        }

        $unidades = \App\Models\Unidad::all();
        $choferes = Chofer::all();
        foreach ($choferes as $i => $chofer) {
            if (isset($unidades[$i])) {
                $unidades[$i]->update(['chofer_id' => $chofer->id]);
            }
        }
    }
}
