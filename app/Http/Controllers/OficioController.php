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
                'dia_solicitado' => 'required|date',
                'dia_fin' => 'nullable|date|after_or_equal:dia_solicitado',
                'nombres' => 'required|string|max:255',
                'apellidos' => 'required|string|max:255',
                'area_adscripcion' => 'required|string|max:255',
            ]);
        }

        // Validación condicional para pase de salida
        if ($request->tipo_oficio === 'pase_salida') {
            $rules = array_merge($rules, [
                'numero_oficio' => 'required|integer',
                'horas_solicitadas' => 'required|integer|min:2|max:8',
                'fecha_pase' => 'required|date',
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
            $diasSolicitados = 1;
            if ($validated['es_rango']) {
                $start = \Carbon\Carbon::parse($validated['dia_solicitado']);
                $end = \Carbon\Carbon::parse($validated['dia_fin']);
                $diasSolicitados = $start->diffInDays($end) + 1;
            }
            
            $validated['dias_totales'] = $diasSolicitados;

            // Validar límite de 8 días anuales
            $diasUsados = Oficio::calcularDiasUsados(Auth::id(), now()->year);
            $diasDisponibles = 8 - $diasUsados;

            if ($diasSolicitados > $diasDisponibles) {
                return redirect()->back()
                    ->withErrors(['dias' => "No cuenta con suficientes días disponibles. Disponibles: {$diasDisponibles}, solicitados: {$diasSolicitados}"])
                    ->withInput();
            }
        }

        // Procesar pase de salida
        if ($request->tipo_oficio === 'pase_salida') {
            $horasSolicitadas = $validated['horas_solicitadas'];
            
            // Validar que las horas sean múltiplo de 2
            if ($horasSolicitadas % 2 !== 0) {
                return redirect()->back()
                    ->withErrors(['horas' => 'Las horas solicitadas deben ser múltiplo de 2.'])
                    ->withInput();
            }

            // Validar límite de 8 horas mensuales
            $mesActual = now()->month;
            $anioActual = now()->year;
            $horasUsadas = Oficio::calcularHorasUsadasMes(Auth::id(), $mesActual, $anioActual);
            $horasDisponibles = 8 - $horasUsadas;

            if ($horasSolicitadas > $horasDisponibles) {
                return redirect()->back()
                    ->withErrors(['horas' => "No cuenta con suficientes horas disponibles este mes. Disponibles: {$horasDisponibles}, solicitadas: {$horasSolicitadas}"])
                    ->withInput();
            }

            $validated['mes_solicitud'] = $mesActual;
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
                'dia_solicitado' => 'required|date',
                'dia_fin' => 'nullable|date|after_or_equal:dia_solicitado',
                'nombres' => 'required|string|max:255',
                'apellidos' => 'required|string|max:255',
                'area_adscripcion' => 'required|string|max:255',
            ]);
        }

        // Para pase de salida
        if ($tipoOficio === 'pase_salida') {
            $rules = array_merge($rules, [
                'numero_oficio' => 'required|integer',
                'horas_solicitadas' => 'required|integer|min:2|max:8',
                'fecha_pase' => 'required|date',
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
            $diasSolicitados = 1;
            if ($validated['es_rango']) {
                $start = \Carbon\Carbon::parse($validated['dia_solicitado']);
                $end = \Carbon\Carbon::parse($validated['dia_fin']);
                $diasSolicitados = $start->diffInDays($end) + 1;
            }
            
            $validated['dias_totales'] = $diasSolicitados;

            // Validar límite de 8 días (excluyendo los días del oficio actual)
            $anioActual = now()->year;
            $diasUsados = Oficio::where('user_id', $oficio->user_id)
                ->where('tipo_oficio', 'dia_extraordinario')
                ->where('id', '!=', $id) // Excluir el oficio actual
                ->whereYear('dia_solicitado', $anioActual)
                ->sum('dias_totales') ?? 0;
            
            $diasDisponibles = 8 - $diasUsados;

            if ($diasSolicitados > $diasDisponibles) {
                return redirect()->back()
                    ->withErrors(['dias' => "No cuenta con suficientes días disponibles. Disponibles: {$diasDisponibles}, solicitados: {$diasSolicitados}"])
                    ->withInput();
            }
        }

        // Procesar pase de salida
        if ($tipoOficio === 'pase_salida') {
            $horasSolicitadas = $validated['horas_solicitadas'] ?? $oficio->horas_solicitadas;
            
            // Validar que las horas sean múltiplo de 2
            if ($horasSolicitadas % 2 !== 0) {
                return redirect()->back()
                    ->withErrors(['horas' => 'Las horas solicitadas deben ser múltiplo de 2.'])
                    ->withInput();
            }

            // Validar límite de 8 horas mensuales (excluyendo el oficio actual)
            $mesActual = now()->month;
            $anioActual = now()->year;
            $horasUsadas = Oficio::where('user_id', $oficio->user_id)
                ->where('tipo_oficio', 'pase_salida')
                ->where('id', '!=', $id) // Excluir el oficio actual
                ->where('mes_solicitud', $mesActual)
                ->whereYear('created_at', $anioActual)
                ->sum('horas_solicitadas') ?? 0;
            
            $horasDisponibles = 8 - $horasUsadas;

            if ($horasSolicitadas > $horasDisponibles) {
                return redirect()->back()
                    ->withErrors(['horas' => "No cuenta con suficientes horas disponibles este mes. Disponibles: {$horasDisponibles}, solicitadas: {$horasSolicitadas}"])
                    ->withInput();
            }

            $validated['mes_solicitud'] = $mesActual;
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
    public function getDiasUsadosAnio()
    {
        $diasUsados = Oficio::calcularDiasUsados(Auth::id(), now()->year);
        $diasRestantes = 8 - $diasUsados;

        return response()->json([
            'dias_usados' => $diasUsados,
            'dias_restantes' => $diasRestantes,
            'contador' => "{$diasUsados}/8"
        ]);
    }

    /**
     * Get horas usadas for current user in current month (API endpoint).
     */
    public function getHorasUsadasMes()
    {
        $horasUsadas = Oficio::calcularHorasUsadasMes(Auth::id());
        $horasRestantes = 8 - $horasUsadas;

        return response()->json([
            'horas_usadas' => $horasUsadas,
            'horas_restantes' => $horasRestantes,
            'contador' => "{$horasUsadas}/8"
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
        $oficio = Oficio::with('user')->findOrFail($id);
        
        // Obtener autoridades desde query params
        $dirigidoId = $request->query('dirigido');
        $autorizaId = $request->query('autoriza');
        $elaboroId = $request->query('elaboro');
        $horaSalida = $request->query('hora_salida');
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
            'oficio', 'dirigido', 'autoriza', 'elaboro', 'ccps', 'horaSalida'
        ));
        
        $pdf->setPaper('letter', 'portrait');
        
        return $pdf->stream("oficio_{$oficio->numero_oficio}.pdf");
    }
}
