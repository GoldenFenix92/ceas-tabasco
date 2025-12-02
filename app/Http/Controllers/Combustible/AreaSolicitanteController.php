<?php

namespace App\Http\Controllers\Combustible;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AreaSolicitanteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $areas = \App\Models\AreaSolicitante::where('activo', true)->get();
        return view('combustible.areas.index', compact('areas'));
    }

    public function getAll()
    {
        return response()->json(\App\Models\AreaSolicitante::where('activo', true)->get());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('combustible.areas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'activo' => 'nullable|boolean',
        ]);

        $validated['activo'] = $request->has('activo');

        \App\Models\AreaSolicitante::create($validated);

        return redirect()->route('combustible.areas-solicitantes.index')
            ->with('success', 'Área solicitante creada exitosamente.');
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
        $area = \App\Models\AreaSolicitante::findOrFail($id);
        return view('combustible.areas.edit', compact('area'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $area = \App\Models\AreaSolicitante::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'activo' => 'nullable|boolean',
        ]);

        $validated['activo'] = $request->has('activo');

        $area->update($validated);

        return redirect()->route('combustible.areas-solicitantes.index')
            ->with('success', 'Área solicitante actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $area = \App\Models\AreaSolicitante::findOrFail($id);
        $area->update(['activo' => false]);

        return redirect()->route('combustible.areas-solicitantes.index')
            ->with('success', 'Área solicitante desactivada exitosamente.');
    }
}
