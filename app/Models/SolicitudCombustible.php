<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SolicitudCombustible extends Model
{
    use SoftDeletes;

    protected $table = 'solicitudes_combustible';

    protected $fillable = [
        'area_solicitante_id',
        'fecha',
        'monto',
        'unidad_id',
        'distancia_km',
        'kilometraje_inicial',
        'kilometraje_final',
        'solicita_tipo',
        'solicita_id',
        'autoriza_id',
        'recibe_tipo',
        'recibe_id',
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
        'distancia_km' => 'decimal:2',
        'kilometraje_inicial' => 'decimal:2',
        'kilometraje_final' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    public function areaSolicitante()
    {
        return $this->belongsTo(AreaSolicitante::class);
    }

    public function unidad()
    {
        return $this->belongsTo(Unidad::class);
    }

    public function autoriza()
    {
        return $this->belongsTo(Directivo::class, 'autoriza_id');
    }

    public function solicita()
    {
        return $this->morphTo();
    }

    public function recibe()
    {
        return $this->morphTo();
    }

    public function actividades()
    {
        return $this->hasMany(ActividadSolicitud::class, 'solicitud_combustible_id')->orderBy('orden');
    }

    // Accessor for folio
    public function getFolioAttribute()
    {
        return 'COMB-' . date('Y', strtotime($this->created_at)) . '-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }
}
