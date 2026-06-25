<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrespondenciaRecepcionada extends Model
{
    use HasFactory;

    protected $table = 'correspondencias_recepcionadas';

    protected $fillable = [
        'folio',
        'fecha',
        'tipo',
        'remitente_id',
        'destinatario_id',
        'asunto_id',
        'asunto_texto',
        'comentario'
    ];

    protected $with = ['remitente', 'destinatario', 'asunto'];

    protected $casts = [
        'fecha' => 'date',
    ];

    /**
     * Boot method para generar folio automático
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->folio)) {
                $year = date('Y');
                $lastCorrespondencia = static::whereYear('created_at', $year)
                    ->orderBy('id', 'desc')
                    ->first();

                $nextNumber = $lastCorrespondencia ? (int) substr($lastCorrespondencia->folio, -4) + 1 : 1;
                $model->folio = sprintf('COR-%s-%04d', $year, $nextNumber);
            }
        });
    }

    /**
     * Relación con Remitente
     */
    public function remitente()
    {
        return $this->belongsTo(Remitente::class);
    }

    /**
     * Relación con Destinatario
     */
    public function destinatario()
    {
        return $this->belongsTo(Destinatario::class);
    }

    /**
     * Relación con Asunto
     */
    public function asunto()
    {
        return $this->belongsTo(Asunto::class);
    }

    /**
     * Relación con Turnados (hasMany)
     */
    public function turnados()
    {
        return $this->hasMany(CorrespondenciaTurnado::class, 'correspondencia_id');
    }

    /**
     * Obtener el asunto (ya sea de la relación o del texto)
     */
    public function getAsuntoCompletoAttribute()
    {
        return $this->asunto ? $this->asunto->nombre : $this->asunto_texto;
    }
}
