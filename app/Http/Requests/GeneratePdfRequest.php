<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GeneratePdfRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'numero_inicial' => 'required|integer|min:1',
            'cantidad_hojas' => 'required|integer|min:1|max:100',
        ];
    }
}
