<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dato;
use App\Imports\DatosImport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    /**
     * Display the main reports interface
     */
    public function index()
    {
        // Obtener hojas únicas ordenadas
        $hojas = Dato::select('nombre_hoja', 'orden_hoja')
            ->distinct()
            ->orderBy('orden_hoja')
            ->pluck('nombre_hoja');

        // Obtener datos agrupados por hoja
        $datosPorHoja = [];
        foreach ($hojas as $hoja) {
            $datosPorHoja[$hoja] = Dato::where('nombre_hoja', $hoja)->get();
        }

        return view('reportes.index', compact('hojas', 'datosPorHoja'));
    }

    /**
     * Import Excel file and store data in database
     */
    public function importarExcel(Request $request)
    {
        $request->validate([
            'archivo' => 'required|mimes:xlsx,xls,csv|max:10240', // Max 10MB
            'filas_encabezado' => 'nullable|integer|min:1|max:5'
        ]);

        try {
            $filasEncabezado = $request->input('filas_encabezado', 1);
            $file = $request->file('archivo');
            $nombreArchivo = $file->getClientOriginalName();
            $path = $file->getRealPath();

            // Detectar nombres de hojas antes de importar
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($path);
            $reader->setReadDataOnly(true);
            $sheetNames = $reader->listWorksheetNames($path);

            // Importar usando la clase DatosImport pasando los nombres de las hojas
            Excel::import(
                new DatosImport($filasEncabezado, $nombreArchivo, $sheetNames),
                $file
            );

            // Contar hojas importadas
            $numHojas = count($sheetNames);
            $mensaje = $numHojas > 1
                ? "¡{$numHojas} hojas importadas correctamente!"
                : "¡Datos importados correctamente!";

            return back()->with('success', $mensaje);
        } catch (\Exception $e) {
            return back()->with('error', 'Error al importar el archivo: ' . $e->getMessage());
        }
    }

    /**
     * Generate PDF from all sheets
     */
    public function generarPdf()
    {
        $datos = Dato::all();

        if ($datos->isEmpty()) {
            return back()->with('error', 'No hay datos para generar el PDF. Primero importa un archivo Excel.');
        }

        // Agrupar por hoja
        $hojas = Dato::select('nombre_hoja', 'orden_hoja')
            ->distinct()
            ->orderBy('orden_hoja')
            ->pluck('nombre_hoja');

        $datosPorHoja = [];
        foreach ($hojas as $hoja) {
            $datosPorHoja[$hoja] = Dato::where('nombre_hoja', $hoja)->get();
        }

        // Cargar vista y generar PDF
        $pdf = Pdf::loadView('reportes.pdf_tabla', compact('hojas', 'datosPorHoja'));
        $pdf->setPaper('letter', 'landscape');

        // Mostrar PDF en el navegador
        return $pdf->stream('reporte-datos.pdf');
    }

    /**
     * Generate PDF from specific sheet
     */
    public function generarPdfHoja($nombreHoja)
    {
        $datos = Dato::where('nombre_hoja', $nombreHoja)->get();

        if ($datos->isEmpty()) {
            return back()->with('error', "No hay datos en la hoja '{$nombreHoja}'.");
        }

        // PDF de una sola hoja
        $pdf = Pdf::loadView('reportes.pdf_hoja', compact('datos', 'nombreHoja'));
        $pdf->setPaper('letter', 'landscape');

        return $pdf->stream("reporte-{$nombreHoja}.pdf");
    }

    /**
     * Clear all imported data
     */
    public function eliminarDatos()
    {
        try {
            Dato::truncate();
            return back()->with('success', 'Todos los datos han sido eliminados.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar los datos: ' . $e->getMessage());
        }
    }

    /**
     * Rename a specific sheet
     */
    public function renombrarHoja(Request $request)
    {
        $request->validate([
            'viejo_nombre' => 'required|string',
            'nuevo_nombre' => 'required|string|max:255'
        ]);

        try {
            Dato::where('nombre_hoja', $request->viejo_nombre)
                ->update(['nombre_hoja' => $request->nuevo_nombre]);

            return back()->with('success', "Hoja renombrada a '{$request->nuevo_nombre}' correctamente.");
        } catch (\Exception $e) {
            return back()->with('error', 'Error al renombrar la hoja: ' . $e->getMessage());
        }
    }

    /**
     * Delete a specific sheet and its data
     */
    public function eliminarHoja($nombreHoja)
    {
        try {
            Dato::where('nombre_hoja', $nombreHoja)->delete();
            return back()->with('success', "Hoja '{$nombreHoja}' eliminada correctamente.");
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar la hoja: ' . $e->getMessage());
        }
    }

    /**
     * Update a specific row's data
     */
    public function actualizarFila(Request $request, $id)
    {
        try {
            $dato = Dato::findOrFail($id);
            $nuevosDatos = $request->except(['_token', '_method']);

            // Reconstruir el array 'datos' manteniendo el orden
            $currentData = $dato->datos;
            foreach ($nuevosDatos as $key => $value) {
                if (strpos($key, 'col_') === 0) {
                    $index = (int) str_replace('col_', '', $key);
                    if (isset($currentData[$index])) {
                        $currentData[$index] = $value;
                    }
                }
            }

            $dato->update(['datos' => $currentData]);

            return response()->json(['success' => true, 'message' => 'Fila actualizada correctamente.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Delete a specific row
     */
    public function eliminarFila($id)
    {
        try {
            Dato::findOrFail($id)->delete();
            return response()->json(['success' => true, 'message' => 'Fila eliminada correctamente.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}
