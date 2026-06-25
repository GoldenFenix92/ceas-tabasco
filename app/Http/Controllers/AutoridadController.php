<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAutoridadRequest;
use App\Http\Requests\UpdateAutoridadRequest;
use App\Models\Autoridad;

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
    public function store(StoreAutoridadRequest $request)
    {
        $validated = $request->validated();

        Autoridad::create($validated);

        return redirect()->route('autoridades.index')
            ->with('success', 'notifications.autoridad_created');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAutoridadRequest $request, string $id)
    {
        $autoridad = Autoridad::findOrFail($id);

        $validated = $request->validated();

        $autoridad->update($validated);

        return redirect()->route('autoridades.index')
            ->with('success', 'notifications.autoridad_updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $autoridad = Autoridad::findOrFail($id);
        $autoridad->delete(); // Soft delete

        return redirect()->route('autoridades.index')
            ->with('success', 'notifications.autoridad_deleted');
    }
}
