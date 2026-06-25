<?php

namespace App\Http\Controllers\Combustible;

use App\Http\Controllers\Controller;
use App\Http\Requests\Combustible\StoreChoferRequest;
use App\Http\Requests\Combustible\UpdateChoferRequest;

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
    public function store(StoreChoferRequest $request)
    {
        $validated = $request->validated();

        \App\Models\Chofer::create($validated);

        return redirect()->route('combustible.directivos.index')
            ->with('success', 'notifications.chofer_created');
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
    public function update(UpdateChoferRequest $request, string $id)
    {
        $chofer = \App\Models\Chofer::findOrFail($id);

        $validated = $request->validated();

        $chofer->update($validated);

        return redirect()->route('combustible.directivos.index')
            ->with('success', 'notifications.chofer_updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $chofer = \App\Models\Chofer::findOrFail($id);
        $chofer->delete();

        return redirect()->route('combustible.directivos.index')
            ->with('success', 'notifications.chofer_deleted');
    }
}
