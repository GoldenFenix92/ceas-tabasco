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
        'turnado_id',
        'turnado_nombre',
        'atender',
        'comentar',
        'conocimiento',
        'archivar',
    ];

    protected $casts = [
        'atender' => 'boolean',
        'comentar' => 'boolean',
        'conocimiento' => 'boolean',
        'archivar' => 'boolean',
    ];

    public function correspondencia()
    {
        return $this->belongsTo(CorrespondenciaRecepcionada::class, 'correspondencia_id');
    }

    public function turnado()
    {
        return $this->belongsTo(Turnado::class);
    }
}
