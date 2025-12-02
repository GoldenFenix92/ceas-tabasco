<?php

namespace App\Imports;

use App\Models\ExampleItem;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ExampleItemImport implements ToModel, WithStartRow
{
    /**
     * @return int
     */
    public function startRow(): int
    {
        return 2; // Saltamos la fila 1 (encabezados)
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Validamos que al menos venga la columna A (índice 0)
        if (!isset($row[0])) {
            return null;
        }

        return new ExampleItem([
            'name' => $row[0], // Columna A
            'description' => $row[1] ?? null, // Columna B
        ]);
    }
}
