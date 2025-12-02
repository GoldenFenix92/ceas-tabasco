<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaSolicitante extends Model
{
    protected $table = 'areas_solicitantes';

    protected $fillable = [
        'nombre',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function solicitudes()
    {
        return $this->hasMany(SolicitudCombustible::class);
    }
}
