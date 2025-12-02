<?php

namespace App\Imports;

use App\Models\Dato;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class SingleSheetImport implements ToCollection
{
    protected $filasEncabezado;
    protected $sheetName;
    protected $orden;
    protected $archivo;

    public function __construct($filasEncabezado, $sheetName, $orden, $archivo)
    {
        $this->filasEncabezado = $filasEncabezado;
        $this->sheetName = $sheetName;
        $this->orden = $orden;
        $this->archivo = $archivo;
    }

    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            return;
        }

        // Separar encabezados de datos
        $encabezadosRaw = $rows->take($this->filasEncabezado);
        $datosRows = $rows->slice($this->filasEncabezado);

        // Analizar estructura de encabezados
        $analisis = $this->analizarEstructuraEncabezados($encabezadosRaw);

        // Procesar cada fila de datos
        foreach ($datosRows as $row) {
            $rowData = $row->toArray();

            // Ignorar filas completamente vacías
            if (empty(array_filter($rowData))) {
                continue;
            }

            // Convertir valores vacíos a null
            $datosLimpios = array_map(function ($value) {
                return ($value === '' || $value === null) ? null : $value;
            }, $rowData);

            // Crear registro con información de la hoja
            Dato::create([
                'nombre_hoja' => $this->sheetName,
                'archivo_origen' => $this->archivo,
                'orden_hoja' => $this->orden,
                'encabezados' => $analisis['encabezados'],
                'estructura_encabezados' => $analisis['estructura'],
                'filas_encabezado' => $this->filasEncabezado,
                'datos' => array_values($datosLimpios),
            ]);
        }
    }

    /**
     * Analizar estructura de encabezados jerárquicos
     */
    private function analizarEstructuraEncabezados(Collection $encabezadosRaw)
    {
        $estructura = [];
        $encabezadosFinales = [];

        if ($this->filasEncabezado == 1) {
            // Caso simple: una sola fila de encabezados
            $fila = $encabezadosRaw->first()->toArray();
            foreach ($fila as $index => $valor) {
                $nombre = $valor ?: "columna_" . ($index + 1);
                $encabezadosFinales[] = $this->sanitizarNombre($nombre);
                $estructura[] = [
                    'nivel' => 0,
                    'texto' => $nombre,
                    'colspan' => 1,
                    'rowspan' => 1,
                    'columna_inicio' => $index,
                ];
            }
        } else {
            // Caso complejo: múltiples filas de encabezados
            $filas = $encabezadosRaw->toArray();
            $numColumnas = max(array_map('count', $filas));

            for ($nivel = 0; $nivel < $this->filasEncabezado; $nivel++) {
                $fila = $filas[$nivel] ?? [];
                $col = 0;

                while ($col < $numColumnas) {
                    $valor = $fila[$col] ?? '';

                    if ($valor !== '' && $valor !== null) {
                        $colspan = 1;
                        if ($nivel < $this->filasEncabezado - 1) {
                            $colspan = $this->detectarColspan($filas, $nivel, $col);
                        }

                        $estructura[] = [
                            'nivel' => $nivel,
                            'texto' => $valor,
                            'colspan' => $colspan,
                            'rowspan' => 1,
                            'columna_inicio' => $col,
                        ];

                        if ($nivel == $this->filasEncabezado - 1) {
                            $nombrePadre = $this->buscarPadre($estructura, $col, $nivel);
                            $nombreFinal = $nombrePadre ? $nombrePadre . '_' . $valor : $valor;
                            $encabezadosFinales[] = $this->sanitizarNombre($nombreFinal);
                        }

                        $col += $colspan;
                    } else {
                        if ($nivel == $this->filasEncabezado - 1 && empty($encabezadosFinales[$col] ?? null)) {
                            $nombrePadre = $this->buscarPadre($estructura, $col, $nivel);
                            $nombreFinal = $nombrePadre ? $nombrePadre . '_' . ($col + 1) : "columna_" . ($col + 1);
                            $encabezadosFinales[] = $this->sanitizarNombre($nombreFinal);
                        }
                        $col++;
                    }
                }
            }
        }

        return [
            'encabezados' => $encabezadosFinales,
            'estructura' => $estructura,
        ];
    }

    private function detectarColspan($filas, $nivelActual, $columnaInicio)
    {
        $colspan = 1;
        $numColumnas = count($filas[$nivelActual]);

        if (!isset($filas[$nivelActual + 1])) {
            return 1;
        }

        $filaSiguiente = $filas[$nivelActual + 1];
        $col = $columnaInicio;

        while ($col < $numColumnas - 1) {
            $col++;
            if (isset($filaSiguiente[$col]) && $filaSiguiente[$col] !== '' && $filaSiguiente[$col] !== null) {
                $colspan++;
            } else {
                break;
            }
        }

        return $colspan;
    }

    private function buscarPadre($estructura, $columna, $nivelActual)
    {
        for ($nivel = $nivelActual - 1; $nivel >= 0; $nivel--) {
            foreach ($estructura as $item) {
                if ($item['nivel'] == $nivel) {
                    $inicio = $item['columna_inicio'];
                    $fin = $inicio + $item['colspan'];
                    if ($columna >= $inicio && $columna < $fin) {
                        return $item['texto'];
                    }
                }
            }
        }
        return null;
    }

    private function sanitizarNombre($nombre)
    {
        $nombre = mb_strtolower($nombre, 'UTF-8');
        $nombre = preg_replace('/[^a-z0-9_]/', '_', $nombre);
        $nombre = preg_replace('/_+/', '_', $nombre);
        $nombre = trim($nombre, '_');
        return $nombre ?: 'columna';
    }
}
