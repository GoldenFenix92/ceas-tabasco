<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DatabaseBackupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'format' => 'required|in:sql,csv',
            'tables' => 'required|array',
            'tables.*' => 'string',
            'filename' => 'nullable|string|max:100|regex:/^[a-zA-Z0-9_-]+$/',
        ];
    }
}
