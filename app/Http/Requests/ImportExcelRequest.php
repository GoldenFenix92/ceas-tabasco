<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportExcelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'archivo' => 'required|mimes:xlsx,xls,csv|max:10240',
            'filas_encabezado' => 'nullable|integer|min:1|max:5',
        ];
    }
}
