<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActividadSolicitud extends Model
{
    protected $table = 'actividades_solicitud';

    protected $fillable = [
        'solicitud_combustible_id',
        'descripcion',
        'orden',
    ];

    public function solicitud()
    {
        return $this->belongsTo(SolicitudCombustible::class, 'solicitud_combustible_id');
    }

    protected function casts(): array
    {
        return [
            'orden' => 'integer',
        ];
    }
}
