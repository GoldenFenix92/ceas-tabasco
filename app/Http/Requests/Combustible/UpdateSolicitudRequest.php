<?php

namespace App\Http\Requests\Combustible;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSolicitudRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'area_solicitante_id' => 'required|exists:areas_solicitantes,id',
            'fecha' => 'required|date',
            'monto' => 'required|numeric|min:0',
            'unidad_id' => 'nullable|string',
            'distancia_km' => 'nullable|numeric|min:0',
            'kilometraje_inicial' => 'nullable|numeric|min:0',
            'kilometraje_final' => 'nullable|numeric|min:0',
            'solicita_tipo' => 'required|in:directivo,chofer',
            'solicita_id' => 'required|integer',
            'autoriza_id' => 'required|exists:directivos,id',
            'recibe_tipo' => 'required|in:directivo,chofer',
            'recibe_id' => 'required|integer',
            'actividades' => 'nullable|string',
        ];
    }
}
