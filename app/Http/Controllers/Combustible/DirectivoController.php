<?php

namespace App\Http\Controllers\Combustible;

use App\Http\Controllers\Controller;
use App\Http\Requests\Combustible\StoreDirectivoRequest;
use App\Http\Requests\Combustible\UpdateDirectivoRequest;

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
    public function store(StoreDirectivoRequest $request)
    {
        $validated = $request->validated();

        \App\Models\Directivo::create($validated);

        return redirect()->route('combustible.directivos.index')
            ->with('success', 'notifications.directivo_created');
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
    public function update(UpdateDirectivoRequest $request, string $id)
    {
        $directivo = \App\Models\Directivo::findOrFail($id);

        $validated = $request->validated();

        $directivo->update($validated);

        return redirect()->route('combustible.directivos.index')
            ->with('success', 'notifications.directivo_updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $directivo = \App\Models\Directivo::findOrFail($id);
        $directivo->delete();

        return redirect()->route('combustible.directivos.index')
            ->with('success', 'notifications.directivo_deleted');
    }
}
