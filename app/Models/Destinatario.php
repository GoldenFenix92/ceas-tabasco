<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destinatario extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'orden'];

    /**
     * Boot method para convertir nombre a mayúsculas automáticamente
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->nombre = strtoupper($model->nombre);
        });
    }

    public function correspondencias()
    {
        return $this->hasMany(CorrespondenciaRecepcionada::class);
    }

    protected function casts(): array
    {
        return [
            'orden' => 'integer',
        ];
    }
}
