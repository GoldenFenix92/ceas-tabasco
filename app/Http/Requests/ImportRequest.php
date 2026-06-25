<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'import_mode' => 'required|in:create,append',
            'pasted_data' => 'required|string',
        ];

        if ($this->import_mode === 'create') {
            $rules['new_table_name'] = 'required|string|max:64';
            $rules['pasted_headers'] = 'required|string';
        } else {
            $rules['target_table'] = 'required|string';
        }

        return $rules;
    }
}
