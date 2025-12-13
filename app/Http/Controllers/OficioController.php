<?php

namespace App\Http\Controllers;

use App\Models\Oficio;
use App\Models\Autoridad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class OficioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $oficios = Oficio::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('oficios.index', compact('oficios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('oficios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validación base
        $rules = [
            'tipo_oficio' => 'required|in:pase_salida,dia_extraordinario,vacaciones',
        ];

        // Validación condicional para día extraordinario
        if ($request->tipo_oficio === 'dia_extraordinario') {
            $rules = array_merge($rules, [
                'numero_oficio' => 'required|integer',
                'dia_solicitado' => 'required|integer|min:1',
                'dia_fin' => 'nullable|integer|gte:dia_solicitado',
                'nombres' => 'required|string|max:255',
                'apellidos' => 'required|string|max:255',
                'area_adscripcion' => 'required|string|max:255',
            ]);
        }

        $validated = $request->validate($rules);
        $validated['user_id'] = Auth::id();

        // Procesar día extraordinario
        if ($request->tipo_oficio === 'dia_extraordinario') {
            $validated['es_rango'] = $request->has('dia_fin') && !empty($request->dia_fin);
            
            // Calcular días totales solicitados
            $diasSolicitados = $validated['es_rango'] 
                ? ($validated['dia_fin'] - $validated['dia_solicitado'] + 1)
                : 1;
            
            $validated['dias_totales'] = $diasSolicitados;

            // Validar límite de 8 días
            $diasUsados = Oficio::calcularDiasUsados(Auth::id());
            $diasDisponibles = 8 - $diasUsados;

            if ($diasSolicitados > $diasDisponibles) {
                return redirect()->back()
                    ->withErrors(['dias' => "No cuenta con suficientes días disponibles. Disponibles: {$diasDisponibles}, solicitados: {$diasSolicitados}"])
                    ->withInput();
            }
        }

        Oficio::create($validated);

        return redirect()->route('oficios.oficios.index')
            ->with('success', 'Oficio creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $oficio = Oficio::with('user')->findOrFail($id);
        return view('oficios.show', compact('oficio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $oficio = Oficio::findOrFail($id);
        return view('oficios.edit', compact('oficio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $oficio = Oficio::findOrFail($id);
        
        // Validación base
        $rules = [
            'tipo_oficio' => 'sometimes|in:pase_salida,dia_extraordinario,vacaciones',
        ];

        // Para día extraordinario
        $tipoOficio = $request->tipo_oficio ?? $oficio->tipo_oficio;
        
        if ($tipoOficio === 'dia_extraordinario') {
            $rules = array_merge($rules, [
                'numero_oficio' => 'required|integer',
                'dia_solicitado' => 'required|integer|min:1',
                'dia_fin' => 'nullable|integer|gte:dia_solicitado',
                'nombres' => 'required|string|max:255',
                'apellidos' => 'required|string|max:255',
                'area_adscripcion' => 'required|string|max:255',
            ]);
        }

        $validated = $request->validate($rules);

        // Procesar día extraordinario
        if ($tipoOficio === 'dia_extraordinario') {
            $validated['es_rango'] = $request->has('dia_fin') && !empty($request->dia_fin);
            
            // Calcular días totales solicitados
            $diasSolicitados = $validated['es_rango'] 
                ? ($validated['dia_fin'] - $validated['dia_solicitado'] + 1)
                : 1;
            
            $validated['dias_totales'] = $diasSolicitados;

            // Validar límite de 8 días (excluyendo los días del oficio actual)
            $diasUsados = Oficio::where('user_id', $oficio->user_id)
                ->where('tipo_oficio', 'dia_extraordinario')
                ->where('id', '!=', $id) // Excluir el oficio actual
                ->sum('dias_totales') ?? 0;
            
            $diasDisponibles = 8 - $diasUsados;

            if ($diasSolicitados > $diasDisponibles) {
                return redirect()->back()
                    ->withErrors(['dias' => "No cuenta con suficientes días disponibles. Disponibles: {$diasDisponibles}, solicitados: {$diasSolicitados}"])
                    ->withInput();
            }
        }

        $oficio->update($validated);

        return redirect()->route('oficios.oficios.index')
            ->with('success', 'Oficio actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $oficio = Oficio::findOrFail($id);
        $oficio->delete(); // Soft delete

        return redirect()->route('oficios.oficios.index')
            ->with('success', 'Oficio eliminado exitosamente.');
    }

    /**
     * Get días usados for current user (API endpoint).
     */
    public function getDiasUsados()
    {
        $diasUsados = Oficio::calcularDiasUsados(Auth::id());
        $diasRestantes = 8 - $diasUsados;

        return response()->json([
            'dias_usados' => $diasUsados,
            'dias_restantes' => $diasRestantes,
            'contador' => "{$diasUsados}/8"
        ]);
    }

    /**
     * Get autoridades for PDF configuration
     */
    public function getAutoridadesParaPDF()
    {
        $autoridades = Autoridad::orderBy('nombre_completo')->get();
        return response()->json($autoridades);
    }

    /**
     * Generate PDF for oficio
     */
    public function generarPDF(Request $request, string $id)
    {
        $oficio = Oficio::findOrFail($id);
        
        // Obtener autoridades desde query params
        $dirigidoId = $request->query('dirigido');
        $autorizaId = $request->query('autoriza');
        $elaboroId = $request->query('elaboro');
        $ccpIdsStr = $request->query('ccp', '');
        
        // Validar que existan los parámetros requeridos
        if (!$dirigidoId || !$autorizaId || !$elaboroId) {
            return response()->json(['error' => 'Faltan parámetros requeridos'], 400);
        }
        
        $dirigido = Autoridad::findOrFail($dirigidoId);
        $autoriza = Autoridad::findOrFail($autorizaId);
        $elaboro = Autoridad::findOrFail($elaboroId);
        
        // Procesar CCPs
        $ccps = collect();
        if ($ccpIdsStr) {
            $ccpIds = explode(',', $ccpIdsStr);
            $ccps = Autoridad::whereIn('id', $ccpIds)->get();
        }
        
        $pdf = PDF::loadView('oficios.pdf_template', compact(
            'oficio', 'dirigido', 'autoriza', 'elaboro', 'ccps'
        ));
        
        $pdf->setPaper('letter', 'portrait');
        
        return $pdf->stream("oficio_{$oficio->numero_oficio}.pdf");
    }
}
