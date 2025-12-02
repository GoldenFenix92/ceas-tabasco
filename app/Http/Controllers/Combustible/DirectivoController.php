<?php

namespace App\Http\Controllers\Combustible;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DirectivoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $directivos = \App\Models\Directivo::orderBy('created_at', 'desc')->get();
        $choferes = \App\Models\Chofer::orderBy('created_at', 'desc')->get();

        return view('combustible.directivos.index', compact('directivos', 'choferes'));
    }

    public function getAll()
    {
        return response()->json(\App\Models\Directivo::select('id', 'nombres', 'apellidos', 'cargo')->get());
    }

    public function getCargo($id)
    {
        $directivo = \App\Models\Directivo::findOrFail($id);
        return response()->json(['cargo' => $directivo->cargo]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('combustible.directivos.create');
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

        \App\Models\Directivo::create($validated);

        return redirect()->route('combustible.directivos.index')
            ->with('success', 'Directivo creado exitosamente.');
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
        $directivo = \App\Models\Directivo::findOrFail($id);
        return view('combustible.directivos.edit', compact('directivo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $directivo = \App\Models\Directivo::findOrFail($id);

        $validated = $request->validate([
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'unidad' => 'nullable|string|max:100',
        ]);

        $directivo->update($validated);

        return redirect()->route('combustible.directivos.index')
            ->with('success', 'Directivo actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $directivo = \App\Models\Directivo::findOrFail($id);
        $directivo->delete();

        return redirect()->route('combustible.directivos.index')
            ->with('success', 'Directivo eliminado exitosamente.');
    }
}
