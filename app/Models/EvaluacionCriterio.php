<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluacionCriterio extends Model
{
    use HasFactory;

    protected $table = 'evaluacion_criterio';

    protected $fillable = [
        'puntaje_obt',
        'evaluacion_id',
        'criterio_id'
    ];
}