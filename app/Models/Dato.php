<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dato extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_hoja',
        'archivo_origen',
        'orden_hoja',
        'encabezados',
        'estructura_encabezados',
        'filas_encabezado',
        'datos',
    ];

    protected $casts = [
        'encabezados' => 'array',
        'estructura_encabezados' => 'array',
        'datos' => 'array',
        'filas_encabezado' => 'integer',
        'orden_hoja' => 'integer',
    ];
}
