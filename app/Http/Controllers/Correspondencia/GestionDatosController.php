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
        $remitentes = Remitente::orderBy('nombre')->get();
        $destinatarios = Destinatario::orderBy('nombre')->get();
        $asuntos = Asunto::orderBy('nombre')->get();
        $turnados = Turnado::orderBy('nombre')->get();

        return view('correspondencia.gestion-datos', compact('remitentes', 'destinatarios', 'asuntos', 'turnados'));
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
