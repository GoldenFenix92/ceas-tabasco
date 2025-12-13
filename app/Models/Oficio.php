<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Oficio extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tipo_oficio',
        'user_id',
        'numero_oficio',
        'dia_solicitado',
        'dia_fin',
        'es_rango',
        'nombres',
        'apellidos',
        'area_adscripcion',
        'dias_totales',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
            'es_rango' => 'boolean',
        ];
    }

    /**
     * Get the user that owns the oficio.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the tipo de oficio label in Spanish.
     */
    public function getTipoOficioLabelAttribute(): string
    {
        return match($this->tipo_oficio) {
            'pase_salida' => 'Pase de salida',
            'dia_extraordinario' => 'Día extraordinario',
            'vacaciones' => 'Vacaciones',
            default => $this->tipo_oficio,
        };
    }

    /**
     * Get full name attribute.
     */
    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombres . ' ' . $this->apellidos);
    }

    /**
     * Calculate total days used by a user for día extraordinario.
     */
    public static function calcularDiasUsados(int $userId): int
    {
        return self::where('user_id', $userId)
            ->where('tipo_oficio', 'dia_extraordinario')
            ->sum('dias_totales') ?? 0;
    }

    /**
     * Get remaining days for a user (8 days limit).
     */
    public static function getDiasRestantes(int $userId): int
    {
        $usados = self::calcularDiasUsados($userId);
        return max(0, 8 - $usados);
    }

    /**
     * Calculate total days for this request.
     */
    public function calcularDiasTotales(): int
    {
        if ($this->tipo_oficio !== 'dia_extraordinario') {
            return 0;
        }

        if ($this->es_rango && $this->dia_fin) {
            return $this->dia_fin - $this->dia_solicitado + 1;
        }

        return 1;
    }
}
