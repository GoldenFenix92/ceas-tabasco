<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->user();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'photo' => ['nullable', 'string'],
            'trash_retention_days' => ['required', 'integer', 'min:1', 'max:30'],
            'categoria' => ['nullable', 'string', 'max:255'],
            'funciones' => ['nullable', 'string'],
        ];
    }
}
