<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportExcelRequest;
use App\Http\Requests\RenameSheetRequest;
use App\Jobs\ProcessExcelImport;
use App\Models\Dato;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    /**
     * Display the main reports interface
     */
    public function index()
    {
        $datosPorHoja = Dato::all()->groupBy('nombre_hoja');
        $hojas = $datosPorHoja->keys();

        return view('reportes.index', compact('hojas', 'datosPorHoja'));
    }

    /**
     * Import Excel file and store data in database
     */
    public function importarExcel(ImportExcelRequest $request)
    {
        $request->validated();

        $file = $request->file('archivo');
        $storedPath = $file->store('imports');

        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($file->getRealPath());
        $reader->setReadDataOnly(true);
        $sheetNames = $reader->listWorksheetNames($file->getRealPath());

        ProcessExcelImport::dispatch(
            filePath: Storage::path($storedPath),
            originalName: $file->getClientOriginalName(),
            headerRows: $request->input('filas_encabezado', 1),
            sheetNames: $sheetNames,
            userId: auth()->id(),
        );

        $numHojas = count($sheetNames);
        $mensaje = $numHojas > 1
            ? "¡{$numHojas} hojas en proceso de importación!"
            : "Archivo en proceso de importación.";

        return back()->with('success', $mensaje);
    }

    /**
     * Generate PDF from all sheets
     */
    public function generarPdf()
    {
        $datos = Dato::all();

        if ($datos->isEmpty()) {
            return back()->with('error', 'notifications.no_data_pdf');
        }

        $datosPorHoja = $datos->groupBy('nombre_hoja');
        $hojas = $datosPorHoja->keys();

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
            return back()->with('success', 'notifications.all_data_deleted');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar los datos: ' . $e->getMessage());
        }
    }

    /**
     * Rename a specific sheet
     */
    public function renombrarHoja(RenameSheetRequest $request)
    {
        $request->validated();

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
