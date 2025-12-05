<?php

namespace App\Http\Controllers\OficialiaPartes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OficialiaPartesController extends Controller
{
    public function index()
    {
        return view('oficialia-partes.index');
    }

    public function generatePdf(Request $request)
    {
        $request->validate([
            'numero_inicial' => 'required|integer|min:1',
            'cantidad_hojas' => 'required|integer|min:1|max:100'
        ]);

        $numeroInicial = $request->input('numero_inicial');
        $cantidadHojas = $request->input('cantidad_hojas');
        $filasPorHoja = 16; // Ajustado al diseño (aumentado de 14 a 16)

        // Calcular total de folios necesarios para llenar las hojas solicitadas
        $totalFolios = $cantidadHojas * $filasPorHoja;

        // Generar todos los folios consecutivos
        $todosLosFolios = range($numeroInicial, $numeroInicial + $totalFolios - 1);

        // Dividir en páginas (chunks)
        $paginas = array_chunk($todosLosFolios, $filasPorHoja);

        $pdf = Pdf::loadView('oficialia-partes.formato-control', [
            'paginas' => $paginas
        ]);

        $pdf->setPaper('letter', 'landscape');

        return $pdf->stream('control-correspondencia.pdf');
    }
}
