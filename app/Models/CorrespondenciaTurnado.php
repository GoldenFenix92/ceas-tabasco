<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorrespondenciaTurnado extends Model
{
    use HasFactory;

    protected $table = 'correspondencia_turnados';

    protected $fillable = [
        'correspondencia_id',
        'turnado_nombre',
        'atender',
        'comentar',
        'conocimiento',
        'archivar'
    ];

    protected $casts = [
        'atender' => 'boolean',
        'comentar' => 'boolean',
        'conocimiento' => 'boolean',
        'archivar' => 'boolean',
    ];

    /**
     * Relación con Correspondencia
     */
    public function correspondencia()
    {
        return $this->belongsTo(CorrespondenciaRecepcionada::class, 'correspondencia_id');
    }

    /**
     * Constantes para los nombres de turnados
     */
    public static function getTurnadosDisponibles()
    {
        return [
            'SUBDIRECCIÓN GENERAL DE OPERACIÓN Y MANTENIMIENTO',
            'SUBDIRECCIÓN DE MANTENIMIENTO A SISTEMAS DE AGUA POTABLE',
            'SUBDIRECCIÓN DE SISTEMAS MUNICIPALES Y ATENCIÓN RURAL',
            'SUBDIRECCIÓN DE CONTROL DE CALIDAD DEL AGUA',
            'SUBDIRECCIÓN DE MANTENIMIENTO ELECTROMECÁNICO',
            'DEPARTAMENTO DE APOYO TÉCNICO',
            'DEPARTAMENTO DE APOYO OPERATIVO',
            'DEPARTAMENTO DE ENLACE ADMINISTRATIVO',
            'DEPARTAMENTO DE REPARACIÓN DE EQUIPOS',
            'ARCHIVO',
            'OTROS'
        ];
    }
}
