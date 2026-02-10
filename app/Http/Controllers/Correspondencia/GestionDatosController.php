<?php

namespace App\Http\Controllers\Correspondencia;

use App\Http\Controllers\Controller;
use App\Models\Remitente;
use App\Models\Destinatario;
use App\Models\Asunto;
use App\Models\Turnado;
use Illuminate\Http\Request;

class GestionDatosController extends Controller
{
    /**
     * Mostrar vista de gestión de datos
     */
    public function index()
    {
        $remitentes = Remitente::orderBy('orden')->orderBy('nombre')->get();
        $destinatarios = Destinatario::orderBy('orden')->orderBy('nombre')->get();
        $asuntos = Asunto::orderBy('orden')->orderBy('nombre')->get();
        $turnados = Turnado::orderBy('orden')->orderBy('nombre')->get();

        return view('correspondencia.gestion-datos', compact('remitentes', 'destinatarios', 'asuntos', 'turnados'));
    }

    /**
     * Reordenar registros
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'tipo' => 'required|in:remitente,destinatario,asunto,turnado',
        ]);

        $model = $this->getModel($request->tipo);

        foreach ($request->ids as $index => $id) {
            $model::where('id', $id)->update(['orden' => $index]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Ordenar por ID (resetear orden custom)
     */
    public function sortById(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:remitente,destinatario,asunto,turnado',
        ]);

        $model = $this->getModel($request->tipo);

        // Obtener todos los registros ordenados por ID
        $registros = $model::orderBy('id')->get();

        // Actualizar el orden basado en el ID
        foreach ($registros as $index => $registro) {
            $registro->update(['orden' => $index]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Almacenar nuevo registro
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo' => 'required|in:remitente,destinatario,asunto,turnado',
            'nombre' => 'required|string|max:255|unique:' . $this->getTipoTable($request->tipo) . ',nombre'
        ], [
            'nombre.unique' => 'Este ' . $request->tipo . ' ya existe.',
            'tipo.required' => 'Debe seleccionar un tipo.',
            'nombre.required' => 'El nombre es obligatorio.'
        ]);

        $model = $this->getModel($request->tipo);
        $model::create(['nombre' => $validated['nombre']]);

        return redirect()->back()->with('success', ucfirst($request->tipo) . ' agregado exitosamente.');
    }

    /**
     * Actualizar registro existente
     */
    public function update(Request $request, $tipo, $id)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:' . $this->getTipoTable($tipo) . ',nombre,' . $id
        ], [
            'nombre.unique' => 'Este nombre ya existe.',
            'nombre.required' => 'El nombre es obligatorio.'
        ]);

        $model = $this->getModel($tipo);
        $registro = $model::findOrFail($id);
        $registro->update(['nombre' => $validated['nombre']]);

        return redirect()->back()->with('success', ucfirst($tipo) . ' actualizado exitosamente.');
    }

    /**
     * Eliminar registro
     */
    public function destroy($tipo, $id)
    {
        $model = $this->getModel($tipo);
        $registro = $model::findOrFail($id);
        $registro->delete();

        return redirect()->back()->with('success', ucfirst($tipo) . ' eliminado exitosamente.');
    }

    /**
     * Obtener clase del modelo según tipo
     */
    private function getModel($tipo)
    {
        return match ($tipo) {
            'remitente' => Remitente::class,
            'destinatario' => Destinatario::class,
            'asunto' => Asunto::class,
            'turnado' => Turnado::class,
            default => abort(404)
        };
    }

    /**
     * Obtener nombre de tabla según tipo
     */
    private function getTipoTable($tipo)
    {
        return match ($tipo) {
            'remitente' => 'remitentes',
            'destinatario' => 'destinatarios',
            'asunto' => 'asuntos',
            'turnado' => 'turnados',
            default => abort(404)
        };
    }
}
