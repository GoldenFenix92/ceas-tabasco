<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Chofer extends Model
{
    use SoftDeletes;

    protected $table = 'choferes';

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

    public function unidades()
    {
        return $this->hasMany(Unidad::class);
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
