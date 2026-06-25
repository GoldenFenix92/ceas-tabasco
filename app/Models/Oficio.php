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
        'horas_solicitadas',
        'mes_solicitud',
        'fecha_pase',
    ];
    protected $casts = [
        'dia_solicitado' => 'date',
        'dia_fin' => 'date',
        'fecha_pase' => 'date',
        'es_rango' => 'boolean',
        'numero_oficio' => 'integer',
        'dias_totales' => 'integer',
        'horas_solicitadas' => 'integer',
        'mes_solicitud' => 'integer',
        'deleted_at' => 'datetime',
    ];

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
     * Calculate total days used by a user for día extraordinario in current year.
     */
    public static function calcularDiasUsados(int $userId, ?int $anio = null): int
    {
        $anio = $anio ?? now()->year;

        return self::where('user_id', $userId)
            ->where('tipo_oficio', 'dia_extraordinario')
            ->whereYear('dia_solicitado', $anio)
            ->sum('dias_totales') ?? 0;
    }

    /**
     * Get remaining days for a user (8 days limit).
     */
    public static function getDiasRestantes(int $userId, ?int $anio = null): int
    {
        $usados = self::calcularDiasUsados($userId, $anio);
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

        if ($this->es_rango && $this->dia_fin && $this->dia_solicitado) {
            // Calculate difference in days inclusive
            return $this->dia_solicitado->diffInDays($this->dia_fin) + 1;
        }

        return 1;
    }

    /**
     * Calculate total hours used by a user for pase_salida in current month.
     */
    public static function calcularHorasUsadasMes(int $userId, ?int $mes = null, ?int $anio = null): int
    {
        $mes = $mes ?? now()->month;
        $anio = $anio ?? now()->year;

        return self::where('user_id', $userId)
            ->where('tipo_oficio', 'pase_salida')
            ->where('mes_solicitud', $mes)
            ->whereYear('created_at', $anio)
            ->sum('horas_solicitadas') ?? 0;
    }

    /**
     * Get remaining hours for a user in current month (8 hours limit).
     */
    public static function getHorasRestantesMes(int $userId, ?int $mes = null, ?int $anio = null): int
    {
        $usadas = self::calcularHorasUsadasMes($userId, $mes, $anio);
        return max(0, 8 - $usadas);
    }
}
