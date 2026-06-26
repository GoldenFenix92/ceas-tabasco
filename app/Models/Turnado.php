<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Turnado
 *
 * @property int $id
 * @property string $nombre
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Turnado newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Turnado newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Turnado query()
 * @method static \Illuminate\Database\Eloquent\Builder|Turnado whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Turnado whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Turnado whereNombre($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Turnado whereUpdatedAt($value)
 * @mixin \Illuminate\Database\Eloquent\Model
 */
class Turnado extends Model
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

    public function correspondenciaTurnados()
    {
        return $this->hasMany(CorrespondenciaTurnado::class);
    }

    protected function casts(): array
    {
        return [
            'orden' => 'integer',
        ];
    }
}
