<?php

namespace App\Http\Controllers\Combustible;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UnidadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $unidades = \App\Models\Unidad::with('chofer')->orderBy('created_at', 'desc')->get();

        return view('combustible.unidades.index', compact('unidades'));
    }

    public function getAll()
    {
        return response()->json(\App\Models\Unidad::with('chofer')->select('id', 'inventario', 'placa', 'marca', 'modelo', 'serie', 'chofer_id')->get());
    }

    public function getDetails($inventario)
    {
        $unidad = \App\Models\Unidad::with('chofer')->where('inventario', $inventario)->first();
        if (!$unidad) {
            return response()->json(['error' => 'Unidad no encontrada'], 404);
        }
        return response()->json($unidad);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('combustible.unidades.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventario' => 'required|string|max:100|unique:unidades,inventario',
            'placa' => 'nullable|string|max:50',
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'serie' => 'nullable|string|max:100',
            'chofer_id' => 'nullable|exists:choferes,id',
        ]);

        \App\Models\Unidad::create($validated);

        return redirect()->route('combustible.unidades.index')
            ->with('success', 'Unidad creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $unidad = \App\Models\Unidad::findOrFail($id);
        return view('combustible.unidades.edit', compact('unidad'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $unidad = \App\Models\Unidad::findOrFail($id);

        $validated = $request->validate([
            'inventario' => 'required|string|max:100|unique:unidades,inventario,' . $id,
            'placa' => 'nullable|string|max:50',
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'serie' => 'nullable|string|max:100',
            'chofer_id' => 'nullable|exists:choferes,id',
        ]);

        $unidad->update($validated);

        return redirect()->route('combustible.unidades.index')
            ->with('success', 'Unidad actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $unidad = \App\Models\Unidad::findOrFail($id);
        $unidad->delete();

        return redirect()->route('combustible.unidades.index')
            ->with('success', 'Unidad eliminada exitosamente.');
    }
}
