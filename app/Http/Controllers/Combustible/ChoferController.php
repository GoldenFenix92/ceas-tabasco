<?php

namespace App\Http\Controllers\Combustible;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChoferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // This redirects to directivos index since they're shown together
        return redirect()->route('combustible.directivos.index');
    }

    public function getAll()
    {
        return response()->json(\App\Models\Chofer::select('id', 'nombres', 'apellidos', 'cargo')->get());
    }

    public function getCargo($id)
    {
        $chofer = \App\Models\Chofer::findOrFail($id);
        return response()->json(['cargo' => $chofer->cargo]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('combustible.choferes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'unidad' => 'nullable|string|max:100',
        ]);

        \App\Models\Chofer::create($validated);

        return redirect()->route('combustible.directivos.index')
            ->with('success', 'Chofer creado exitosamente.');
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
        $chofer = \App\Models\Chofer::findOrFail($id);
        return view('combustible.choferes.edit', compact('chofer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $chofer = \App\Models\Chofer::findOrFail($id);

        $validated = $request->validate([
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'unidad' => 'nullable|string|max:100',
        ]);

        $chofer->update($validated);

        return redirect()->route('combustible.directivos.index')
            ->with('success', 'Chofer actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $chofer = \App\Models\Chofer::findOrFail($id);
        $chofer->delete();

        return redirect()->route('combustible.directivos.index')
            ->with('success', 'Chofer eliminado exitosamente.');
    }
}
