<?php

namespace App\Http\Requests\Correspondencia;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCorrespondenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fecha' => 'required|date',
            'tipo' => 'nullable|string|max:255',
            'remitente_id' => 'nullable|exists:remitentes,id',
            'destinatario_id' => 'nullable|exists:destinatarios,id',
            'asunto_id' => 'nullable|exists:asuntos,id',
            'asunto_texto' => 'nullable|string',
            'comentario' => 'nullable|string',
            'turnados' => 'nullable|array',
            'turnados.*.turnado_id' => 'required|exists:turnados,id',
            'turnados.*.atender' => 'nullable|boolean',
            'turnados.*.comentar' => 'nullable|boolean',
            'turnados.*.conocimiento' => 'nullable|boolean',
            'turnados.*.archivar' => 'nullable|boolean',
        ];
    }
}
