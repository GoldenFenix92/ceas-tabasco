<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Directivo extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nombres',
        'apellidos',
        'cargo',
        'unidad',
    ];

    public function getNombreCompletoAttribute()
    {
        return "{$this->nombres} {$this->apellidos}";
    }

    public function unidad()
    {
        return $this->belongsTo(Unidad::class, 'unidad', 'inventario');
    }

    public function solicitudesAutoriza()
    {
        return $this->hasMany(SolicitudCombustible::class, 'autoriza_id');
    }

    public function solicitudesSolicita()
    {
        return $this->morphMany(SolicitudCombustible::class, 'solicita');
    }

    public function solicitudesRecibe()
    {
        return $this->morphMany(SolicitudCombustible::class, 'recibe');
    }

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }
}
