<?php

namespace App\Http\Controllers\Correspondencia;

use App\Http\Controllers\Controller;
use App\Http\Requests\Correspondencia\StoreCorrespondenciaRequest;
use App\Http\Requests\Correspondencia\UpdateCorrespondenciaRequest;
use App\Models\CorrespondenciaRecepcionada;
use App\Models\CorrespondenciaTurnado;
use App\Models\Remitente;
use App\Models\Destinatario;
use App\Models\Asunto;
use App\Models\Turnado;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CorrespondenciaRecepcionadaController extends Controller
{
    public function index()
    {
        $correspondencias = CorrespondenciaRecepcionada::with(['remitente', 'destinatario', 'asunto'])
            ->orderBy('fecha', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $turnados = Turnado::orderBy('orden')->get();

        return view('correspondencia.recepcionada.index', compact('correspondencias', 'turnados'));
    }

    public function create()
    {
        $remitentes = Remitente::orderBy('orden')->orderBy('nombre')->get();
        $destinatarios = Destinatario::orderBy('orden')->orderBy('nombre')->get();
        $asuntos = Asunto::orderBy('orden')->orderBy('nombre')->get();
        $turnados = Turnado::orderBy('orden')->get();

        return view('correspondencia.recepcionada.create', compact('remitentes', 'destinatarios', 'asuntos', 'turnados'));
    }

    public function store(StoreCorrespondenciaRequest $request)
    {
        $validated = $request->validated();

        $correspondencia = CorrespondenciaRecepcionada::create([
            'fecha' => $validated['fecha'],
            'tipo' => $validated['tipo'] ?? null,
            'remitente_id' => $validated['remitente_id'] ?? null,
            'destinatario_id' => $validated['destinatario_id'] ?? null,
            'asunto_id' => $validated['asunto_id'] ?? null,
            'asunto_texto' => $validated['asunto_texto'] ?? null,
            'comentario' => $validated['comentario'] ?? null,
        ]);

        if (isset($validated['turnados']) && is_array($validated['turnados'])) {
            foreach ($validated['turnados'] as $turnadoData) {
                $turnado = Turnado::find($turnadoData['turnado_id']);
                if (!$turnado) {
                    continue;
                }

                CorrespondenciaTurnado::create([
                    'correspondencia_id' => $correspondencia->id,
                    'turnado_id' => $turnado->id,
                    'turnado_nombre' => $turnado->nombre,
                    'atender' => $turnadoData['atender'] ?? false,
                    'comentar' => $turnadoData['comentar'] ?? false,
                    'conocimiento' => $turnadoData['conocimiento'] ?? false,
                    'archivar' => $turnadoData['archivar'] ?? false,
                ]);
            }
        }

        return redirect()->route('correspondencia.recepcionada.index')
            ->with('success', 'Correspondencia creada exitosamente. Folio: ' . $correspondencia->folio);
    }

    public function show(string $id)
    {
        $correspondencia = CorrespondenciaRecepcionada::with(['remitente', 'destinatario', 'asunto', 'turnados.turnado'])->findOrFail($id);
        return view('correspondencia.recepcionada.show', compact('correspondencia'));
    }

    public function edit(Request $request, string $id)
    {
        $correspondencia = CorrespondenciaRecepcionada::with('turnados')->findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $correspondencia->id,
                'fecha' => $correspondencia->fecha->format('Y-m-d'),
                'tipo' => $correspondencia->tipo,
                'remitente_id' => $correspondencia->remitente_id,
                'destinatario_id' => $correspondencia->destinatario_id,
                'asunto_id' => $correspondencia->asunto_id,
                'asunto_texto' => $correspondencia->asunto_texto,
                'comentario' => $correspondencia->comentario,
                'turnados' => $correspondencia->turnados->map(function ($turnado) {
                    return [
                        'turnado_id' => $turnado->turnado_id,
                        'atender' => (bool) $turnado->atender,
                        'comentar' => (bool) $turnado->comentar,
                        'conocimiento' => (bool) $turnado->conocimiento,
                        'archivar' => (bool) $turnado->archivar,
                    ];
                }),
            ]);
        }

        $remitentes = Remitente::orderBy('orden')->orderBy('nombre')->get();
        $destinatarios = Destinatario::orderBy('orden')->orderBy('nombre')->get();
        $asuntos = Asunto::orderBy('orden')->orderBy('nombre')->get();
        $turnados = Turnado::orderBy('orden')->get();

        return view('correspondencia.recepcionada.edit', compact('correspondencia', 'remitentes', 'destinatarios', 'asuntos', 'turnados'));
    }

    public function update(UpdateCorrespondenciaRequest $request, string $id)
    {
        $correspondencia = CorrespondenciaRecepcionada::findOrFail($id);

        $validated = $request->validated();

        $correspondencia->update([
            'fecha' => $validated['fecha'],
            'tipo' => $validated['tipo'] ?? null,
            'remitente_id' => $validated['remitente_id'] ?? null,
            'destinatario_id' => $validated['destinatario_id'] ?? null,
            'asunto_id' => $validated['asunto_id'] ?? null,
            'asunto_texto' => $validated['asunto_texto'] ?? null,
            'comentario' => $validated['comentario'] ?? null,
        ]);

        $correspondencia->turnados()->delete();

        if (isset($validated['turnados']) && is_array($validated['turnados'])) {
            foreach ($validated['turnados'] as $turnadoData) {
                $turnado = Turnado::find($turnadoData['turnado_id']);
                if (!$turnado) {
                    continue;
                }

                CorrespondenciaTurnado::create([
                    'correspondencia_id' => $correspondencia->id,
                    'turnado_id' => $turnado->id,
                    'turnado_nombre' => $turnado->nombre,
                    'atender' => $turnadoData['atender'] ?? false,
                    'comentar' => $turnadoData['comentar'] ?? false,
                    'conocimiento' => $turnadoData['conocimiento'] ?? false,
                    'archivar' => $turnadoData['archivar'] ?? false,
                ]);
            }
        }

        return redirect()->route('correspondencia.recepcionada.index')
            ->with('success', 'notifications.correspondencia_updated');
    }

    public function destroy(string $id)
    {
        $correspondencia = CorrespondenciaRecepcionada::findOrFail($id);
        $folio = $correspondencia->folio;
        $correspondencia->delete();

        return redirect()->route('correspondencia.recepcionada.index')
            ->with('success', "Correspondencia {$folio} eliminada exitosamente.");
    }

    public function generatePdf(string $id, string $tipo = 'con-asunto')
    {
        $correspondencia = CorrespondenciaRecepcionada::with(['remitente', 'destinatario', 'asunto', 'turnados'])->findOrFail($id);

        $turnadosDisponibles = Turnado::orderBy('orden', 'asc')->pluck('nombre');
        $turnadosMarcados = $correspondencia->turnados->keyBy('turnado_nombre');

        $template = match ($tipo) {
            'sin-asunto' => 'correspondencia.recepcionada.pdf-sin-asunto',
            'asunto-sin-remitente' => 'correspondencia.recepcionada.pdf-asunto-sin-remitente',
            default => 'correspondencia.recepcionada.pdf',
        };

        $pdf = Pdf::loadView($template, compact('correspondencia', 'turnadosDisponibles', 'turnadosMarcados'));

        $pdf->setPaper('letter', 'landscape');

        return $pdf->stream("Correspondencia_{$correspondencia->folio}.pdf");
    }
}
