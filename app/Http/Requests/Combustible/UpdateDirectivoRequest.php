<?php

namespace App\Http\Requests\Combustible;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDirectivoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'unidad' => 'nullable|string|max:100',
        ];
    }
}
