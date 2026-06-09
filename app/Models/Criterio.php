<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterio extends Model
{
    protected $table = 'criterio';

    protected $fillable = ['nombre_criterio', 'puntaje_max', 'descripcion_criterio'];

    public function evaluaciones()
    {
        return $this->belongsToMany(Evaluacion::class, 'evaluacion_criterio')
                    ->withPivot('puntaje_obt')
                    ->withTimestamps();
    }
}