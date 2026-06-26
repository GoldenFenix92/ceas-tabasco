<?php

namespace Database\Seeders;

use App\Models\Unidad;
use Illuminate\Database\Seeder;

class UnidadSeeder extends Seeder
{
    public function run(): void
    {
        $unidades = [
            ['inventario' => 'U-001', 'placa' => 'TB-1234-A', 'marca' => 'TOYOTA', 'modelo' => 'HILUX 2023', 'serie' => '3TMLZ5FV0PM123456'],
            ['inventario' => 'U-002', 'placa' => 'TB-5678-B', 'marca' => 'NISSAN', 'modelo' => 'NP300 2022', 'serie' => '3N6DD22T4YK123456'],
            ['inventario' => 'U-003', 'placa' => 'TB-9012-C', 'marca' => 'FORD', 'modelo' => 'RANGER 2024', 'serie' => '1FTRF12W0XKA12345'],
            ['inventario' => 'U-004', 'placa' => 'TB-3456-D', 'marca' => 'CHEVROLET', 'modelo' => 'SILVERADO 2023', 'serie' => '3GCUKSEC5JG123456'],
            ['inventario' => 'U-005', 'placa' => 'TB-7890-E', 'marca' => 'RAM', 'modelo' => 'RAM 4000 2022', 'serie' => '3C63R3EL3HG123456'],
        ];

        foreach ($unidades as $unidad) {
            Unidad::firstOrCreate(
                ['inventario' => $unidad['inventario']],
                $unidad
            );
        }
    }
}
