<?php

namespace App\Http\Controllers\Correspondencia;

use App\Http\Controllers\Controller;
use App\Models\CorrespondenciaRecepcionada;
use App\Models\CorrespondenciaTurnado;
use App\Models\Remitente;
use App\Models\Destinatario;
use App\Models\Asunto;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class CorrespondenciaRecepcionadaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $correspondencias = CorrespondenciaRecepcionada::with(['remitente', 'destinatario', 'asunto'])
            ->orderBy('fecha', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('correspondencia.recepcionada.index', compact('correspondencias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $remitentes = Remitente::orderBy('orden')->orderBy('nombre')->get();
        $destinatarios = Destinatario::orderBy('orden')->orderBy('nombre')->get();
        $asuntos = Asunto::orderBy('orden')->orderBy('nombre')->get();
        $turnadosDisponibles = \App\Models\Turnado::orderBy('orden')->pluck('nombre')->toArray();

        return view('correspondencia.recepcionada.create', compact('remitentes', 'destinatarios', 'asuntos', 'turnadosDisponibles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'tipo' => 'nullable|string|max:255',
            'remitente_id' => 'nullable|exists:remitentes,id',
            'destinatario_id' => 'nullable|exists:destinatarios,id',
            'asunto_id' => 'nullable|exists:asuntos,id',
            'asunto_texto' => 'nullable|string',
            'comentario' => 'nullable|string',
            'turnados' => 'nullable|array',
            'turnados.*.nombre' => 'required|string',
            'turnados.*.atender' => 'nullable|boolean',
            'turnados.*.comentar' => 'nullable|boolean',
            'turnados.*.conocimiento' => 'nullable|boolean',
            'turnados.*.archivar' => 'nullable|boolean',
        ]);

        // Crear correspondencia
        $correspondencia = CorrespondenciaRecepcionada::create([
            'fecha' => $validated['fecha'],
            'tipo' => $validated['tipo'] ?? null,
            'remitente_id' => $validated['remitente_id'] ?? null,
            'destinatario_id' => $validated['destinatario_id'] ?? null,
            'asunto_id' => $validated['asunto_id'] ?? null,
            'asunto_texto' => $validated['asunto_texto'] ?? null,
            'comentario' => $validated['comentario'] ?? null,
        ]);

        // Crear turnados
        if (isset($validated['turnados']) && is_array($validated['turnados'])) {
            foreach ($validated['turnados'] as $turnado) {
                CorrespondenciaTurnado::create([
                    'correspondencia_id' => $correspondencia->id,
                    'turnado_nombre' => $turnado['nombre'],
                    'atender' => $turnado['atender'] ?? false,
                    'comentar' => $turnado['comentar'] ?? false,
                    'conocimiento' => $turnado['conocimiento'] ?? false,
                    'archivar' => $turnado['archivar'] ?? false,
                ]);
            }
        }

        return redirect()->route('correspondencia.recepcionada.index')
            ->with('success', 'Correspondencia creada exitosamente. Folio: ' . $correspondencia->folio);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $correspondencia = CorrespondenciaRecepcionada::with(['remitente', 'destinatario', 'asunto', 'turnados'])->findOrFail($id);
        return view('correspondencia.recepcionada.show', compact('correspondencia'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $correspondencia = CorrespondenciaRecepcionada::with('turnados')->findOrFail($id);
        $remitentes = Remitente::orderBy('orden')->orderBy('nombre')->get();
        $destinatarios = Destinatario::orderBy('orden')->orderBy('nombre')->get();
        $asuntos = Asunto::orderBy('orden')->orderBy('nombre')->get();
        $turnadosDisponibles = \App\Models\Turnado::orderBy('orden')->pluck('nombre')->toArray();

        return view('correspondencia.recepcionada.edit', compact('correspondencia', 'remitentes', 'destinatarios', 'asuntos', 'turnadosDisponibles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $correspondencia = CorrespondenciaRecepcionada::findOrFail($id);

        $validated = $request->validate([
            'fecha' => 'required|date',
            'tipo' => 'nullable|string|max:255',
            'remitente_id' => 'nullable|exists:remitentes,id',
            'destinatario_id' => 'nullable|exists:destinatarios,id',
            'asunto_id' => 'nullable|exists:asuntos,id',
            'asunto_texto' => 'nullable|string',
            'comentario' => 'nullable|string',
            'turnados' => 'nullable|array',
            'turnados.*.nombre' => 'required|string',
            'turnados.*.atender' => 'nullable|boolean',
            'turnados.*.comentar' => 'nullable|boolean',
            'turnados.*.conocimiento' => 'nullable|boolean',
            'turnados.*.archivar' => 'nullable|boolean',
        ]);

        // Actualizar correspondencia
        $correspondencia->update([
            'fecha' => $validated['fecha'],
            'tipo' => $validated['tipo'] ?? null,
            'remitente_id' => $validated['remitente_id'] ?? null,
            'destinatario_id' => $validated['destinatario_id'] ?? null,
            'asunto_id' => $validated['asunto_id'] ?? null,
            'asunto_texto' => $validated['asunto_texto'] ?? null,
            'comentario' => $validated['comentario'] ?? null,
        ]);

        // Eliminar turnados existentes y recrear
        $correspondencia->turnados()->delete();

        if (isset($validated['turnados']) && is_array($validated['turnados'])) {
            foreach ($validated['turnados'] as $turnado) {
                CorrespondenciaTurnado::create([
                    'correspondencia_id' => $correspondencia->id,
                    'turnado_nombre' => $turnado['nombre'],
                    'atender' => $turnado['atender'] ?? false,
                    'comentar' => $turnado['comentar'] ?? false,
                    'conocimiento' => $turnado['conocimiento'] ?? false,
                    'archivar' => $turnado['archivar'] ?? false,
                ]);
            }
        }

        return redirect()->route('correspondencia.recepcionada.index')
            ->with('success', 'Correspondencia actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $correspondencia = CorrespondenciaRecepcionada::findOrFail($id);
        $folio = $correspondencia->folio;
        $correspondencia->delete();

        return redirect()->route('correspondencia.recepcionada.index')
            ->with('success', "Correspondencia {$folio} eliminada exitosamente.");
    }

    /**
     * Generate PDF for the specified resource.
     */
    public function generatePdf(string $id, string $tipo = 'con-asunto')
    {
        $correspondencia = CorrespondenciaRecepcionada::with(['remitente', 'destinatario', 'asunto', 'turnados'])->findOrFail($id);

        // Obtener todos los turnados de la base de datos ordenados por orden ascendentemente
        $turnadosDisponibles = \App\Models\Turnado::orderBy('orden', 'asc')->pluck('nombre');
        $turnadosMarcados = $correspondencia->turnados->keyBy('turnado_nombre');

        // Determinar qué plantilla PDF usar según el tipo
        $template = match ($tipo) {
            'sin-asunto' => 'correspondencia.recepcionada.pdf-sin-asunto',
            'asunto-sin-remitente' => 'correspondencia.recepcionada.pdf-asunto-sin-remitente',
            default => 'correspondencia.recepcionada.pdf',
        };

        $pdf = Pdf::loadView($template, compact('correspondencia', 'turnadosDisponibles', 'turnadosMarcados'));

        // Configurar PDF en orientación horizontal (Landscape) tamaño Letter
        $pdf->setPaper('letter', 'landscape');

        return $pdf->stream("Correspondencia_{$correspondencia->folio}.pdf");
    }
}
