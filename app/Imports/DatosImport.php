<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DatosImport implements WithMultipleSheets
{
    protected $filasEncabezado;
    protected $nombreArchivo;
    protected $sheetNames;

    public function __construct($filasEncabezado = 1, $nombreArchivo = null, $sheetNames = [])
    {
        $this->filasEncabezado = $filasEncabezado;
        $this->nombreArchivo = $nombreArchivo;
        $this->sheetNames = $sheetNames;
    }

    /**
     * Define un import por cada hoja del Excel
     */
    public function sheets(): array
    {
        $sheets = [];

        // Si tenemos nombres de hojas detectados, usamos esos
        if (!empty($this->sheetNames)) {
            foreach ($this->sheetNames as $index => $name) {
                $sheets[$index] = new SingleSheetImport(
                    $this->filasEncabezado,
                    $name,
                    $index + 1,
                    $this->nombreArchivo
                );
            }
        } else {
            // Fallback por si no se pasaron nombres (para compatibilidad)
            // Solo intentamos la primera hoja para evitar errores
            $sheets[0] = new SingleSheetImport(
                $this->filasEncabezado,
                "Hoja 1",
                1,
                $this->nombreArchivo
            );
        }

        return $sheets;
    }
}
