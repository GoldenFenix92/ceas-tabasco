<?php

namespace App\Http\Controllers\Combustible;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SolicitudCombustibleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $solicitudes = \App\Models\SolicitudCombustible::with(['areaSolicitante', 'unidad', 'autoriza'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('combustible.solicitudes.index', compact('solicitudes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('combustible.solicitudes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'area_solicitante_id' => 'required|exists:areas_solicitantes,id',
            'fecha' => 'required|date',
            'monto' => 'required|numeric|min:0',
            'unidad_id' => 'nullable|string',
            'distancia_km' => 'nullable|numeric|min:0',
            'kilometraje_inicial' => 'nullable|numeric|min:0',
            'kilometraje_final' => 'nullable|numeric|min:0',
            'solicita_tipo' => 'required|in:directivo,chofer',
            'solicita_id' => 'required|integer',
            'autoriza_id' => 'required|exists:directivos,id',
            'recibe_tipo' => 'required|in:directivo,chofer',
            'recibe_id' => 'required|integer',
            'actividades' => 'nullable|string',
        ]);

        // Remove unidad_id if empty
        if (empty($validated['unidad_id'])) {
            $validated['unidad_id'] = null;
        }

        $solicitud = \App\Models\SolicitudCombustible::create($validated);

        // Save activities if provided
        if (!empty($request->actividades)) {
            $actividades = json_decode($request->actividades, true);
            if (is_array($actividades)) {
                foreach ($actividades as $index => $actividad) {
                    if (!is_string($actividad) || trim($actividad) === '') {
                        continue;
                    }
                    \App\Models\ActividadSolicitud::create([
                        'solicitud_combustible_id' => $solicitud->id,
                        'descripcion' => mb_substr(trim($actividad), 0, 500),
                        'orden' => $index,
                    ]);
                }
            }
        }

        return redirect()->route('combustible.solicitudes.index')
            ->with('success', 'Solicitud de combustible creada exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $solicitud = \App\Models\SolicitudCombustible::with(['actividades', 'areaSolicitante', 'unidad'])->findOrFail($id);
        return view('combustible.solicitudes.edit', compact('solicitud'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $solicitud = \App\Models\SolicitudCombustible::findOrFail($id);

        $validated = $request->validate([
            'area_solicitante_id' => 'required|exists:areas_solicitantes,id',
            'fecha' => 'required|date',
            'monto' => 'required|numeric|min:0',
            'unidad_id' => 'nullable|string',
            'distancia_km' => 'nullable|numeric|min:0',
            'kilometraje_inicial' => 'nullable|numeric|min:0',
            'kilometraje_final' => 'nullable|numeric|min:0',
            'solicita_tipo' => 'required|in:directivo,chofer',
            'solicita_id' => 'required|integer',
            'autoriza_id' => 'required|exists:directivos,id',
            'recibe_tipo' => 'required|in:directivo,chofer',
            'recibe_id' => 'required|integer',
            'actividades' => 'nullable|string',
        ]);

        if (empty($validated['unidad_id'])) {
            $validated['unidad_id'] = null;
        }

        $solicitud->update($validated);

        // Update activities
        if (!empty($request->actividades)) {
            // Delete old activities
            $solicitud->actividades()->delete();

            // Add new activities
            $actividades = json_decode($request->actividades, true);
            if (is_array($actividades)) {
                foreach ($actividades as $index => $actividad) {
                    if (!is_string($actividad) || trim($actividad) === '') {
                        continue;
                    }
                    \App\Models\ActividadSolicitud::create([
                        'solicitud_combustible_id' => $solicitud->id,
                        'descripcion' => mb_substr(trim($actividad), 0, 500),
                        'orden' => $index,
                    ]);
                }
            }
        }

        return redirect()->route('combustible.solicitudes.index')
            ->with('success', 'Solicitud actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $solicitud = \App\Models\SolicitudCombustible::findOrFail($id);
        $solicitud->delete(); // Soft delete

        return redirect()->route('combustible.solicitudes.index')
            ->with('success', 'Solicitud eliminada exitosamente.');
    }

    /**
     * Generate PDF for solicitud
     */
    public function generatePdf(string $id)
    {
        $solicitud = \App\Models\SolicitudCombustible::with([
            'areaSolicitante',
            'unidad.chofer',
            'actividades',
            'autoriza'
        ])->findOrFail($id);

        // Get solicita and recibe based on type
        if ($solicitud->solicita_tipo === 'directivo') {
            $solicita = \App\Models\Directivo::find($solicitud->solicita_id);
        } else {
            $solicita = \App\Models\Chofer::find($solicitud->solicita_id);
        }

        if ($solicitud->recibe_tipo === 'directivo') {
            $recibe = \App\Models\Directivo::find($solicitud->recibe_id);
        } else {
            $recibe = \App\Models\Chofer::find($solicitud->recibe_id);
        }

        $pdf = Pdf::loadView('combustible.solicitudes.pdf', compact('solicitud', 'solicita', 'recibe'));

        return $pdf->stream('solicitud-' . $solicitud->folio . '.pdf');
    }
}
