<?php

namespace App\Http\Requests\Correspondencia;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGestionDatoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function getTipoTable(string $tipo): string
    {
        return match ($tipo) {
            'remitente' => 'remitentes',
            'destinatario' => 'destinatarios',
            'asunto' => 'asuntos',
            'turnado' => 'turnados',
            default => throw new \InvalidArgumentException("Tipo inválido: {$tipo}"),
        };
    }

    public function rules(): array
    {
        $tipo = $this->route('tipo');

        return [
            'nombre' => 'required|string|max:255|unique:' . $this->getTipoTable($tipo) . ',nombre,' . $this->route('id'),
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.unique' => 'Este nombre ya existe.',
            'nombre.required' => 'El nombre es obligatorio.',
        ];
    }
}
