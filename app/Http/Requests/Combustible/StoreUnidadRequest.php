<?php

namespace App\Http\Requests\Combustible;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnidadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'inventario' => 'required|string|max:100|unique:unidades,inventario',
            'placa' => 'nullable|string|max:50',
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'serie' => 'nullable|string|max:100',
            'chofer_id' => 'nullable|exists:choferes,id',
        ];
    }
}
