<?php

namespace App\Http\Requests\Correspondencia;

use Illuminate\Foundation\Http\FormRequest;

class StoreGestionDatoRequest extends FormRequest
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
        return [
            'tipo' => 'required|in:remitente,destinatario,asunto,turnado',
            'nombre' => 'required|string|max:255|unique:' . $this->getTipoTable($this->tipo) . ',nombre',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.unique' => 'Este ' . $this->tipo . ' ya existe.',
            'tipo.required' => 'Debe seleccionar un tipo.',
            'nombre.required' => 'El nombre es obligatorio.',
        ];
    }
}
