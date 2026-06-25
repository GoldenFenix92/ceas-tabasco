<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RenameSheetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'viejo_nombre' => 'required|string',
            'nuevo_nombre' => 'required|string|max:255',
        ];
    }
}
