<?php

namespace App\Http\Controllers;

use App\Models\Autoridad;
use Illuminate\Http\Request;

class AutoridadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $autoridades = Autoridad::orderBy('created_at', 'desc')->get();
        return view('autoridades.index', compact('autoridades'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
        ]);

        Autoridad::create($validated);

        return redirect()->route('autoridades.index')
            ->with('success', 'Autoridad creada exitosamente.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $autoridad = Autoridad::findOrFail($id);

        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
        ]);

        $autoridad->update($validated);

        return redirect()->route('autoridades.index')
            ->with('success', 'Autoridad actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $autoridad = Autoridad::findOrFail($id);
        $autoridad->delete(); // Soft delete

        return redirect()->route('autoridades.index')
            ->with('success', 'Autoridad eliminada exitosamente.');
    }
}
