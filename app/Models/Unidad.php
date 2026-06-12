<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unidad extends Model
{
    use SoftDeletes;

    protected $table = 'unidades';

    protected $fillable = [
        'inventario',
        'placa',
        'marca',
        'modelo',
        'serie',
        'chofer_id',
    ];

    public function chofer()
    {
        return $this->belongsTo(Chofer::class);
    }

    public function solicitudes()
    {
        return $this->hasMany(SolicitudCombustible::class);
    }

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }
}
