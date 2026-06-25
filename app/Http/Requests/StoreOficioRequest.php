<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOficioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'tipo_oficio' => 'required|in:pase_salida,dia_extraordinario,vacaciones',
        ];

        if ($this->tipo_oficio === 'dia_extraordinario') {
            $rules = array_merge($rules, [
                'numero_oficio' => 'required|integer',
                'dia_solicitado' => 'required|date',
                'dia_fin' => 'nullable|date|after_or_equal:dia_solicitado',
                'nombres' => 'required|string|max:255',
                'apellidos' => 'required|string|max:255',
                'area_adscripcion' => 'required|string|max:255',
            ]);
        }

        if ($this->tipo_oficio === 'pase_salida') {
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
