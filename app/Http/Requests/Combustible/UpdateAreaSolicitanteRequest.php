<?php

namespace App\Http\Requests\Combustible;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAreaSolicitanteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:255',
            'activo' => 'nullable|boolean',
        ];
    }
}
