<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOficioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $oficio = $this->route('oficio');

        $rules = [
            'tipo_oficio' => 'sometimes|in:pase_salida,dia_extraordinario,vacaciones',
        ];

        $tipoOficio = $this->tipo_oficio ?? $oficio->tipo_oficio;

        if ($tipoOficio === 'dia_extraordinario') {
            $rules = array_merge($rules, [
                'numero_oficio' => 'required|integer',
                'dia_solicitado' => 'required|date',
                'dia_fin' => 'nullable|date|after_or_equal:dia_solicitado',
                'nombres' => 'required|string|max:255',
                'apellidos' => 'required|string|max:255',
                'area_adscripcion' => 'required|string|max:255',
            ]);
        }

        if ($tipoOficio === 'pase_salida') {
            $rules = array_merge($rules, [
                'numero_oficio' => 'required|integer',
                'horas_solicitadas' => 'required|integer|min:2|max:8',
                'fecha_pase' => 'required|date',
                'nombres' => 'required|string|max:255',
                'apellidos' => 'required|string|max:255',
                'area_adscripcion' => 'required|string|max:255',
            ]);
        }

        return $rules;
    }
}
