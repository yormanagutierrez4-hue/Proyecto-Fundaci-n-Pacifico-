<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{
    use HasFactory;

    protected $table = 'evaluaciones';
    protected $primaryKey = 'id'; 

    // Campos fillable unificados (usando orden_compra_id y comentarios para hacer match con tu base de datos)
    protected $fillable = [
        'orden_compra_id', 
        'proveedor_id',  
        'dia_evaluacion', 
        'mes_evaluacion', 
        'anio_evaluacion', 
        'puntaje_total', 
        'comentarios' 
    ];

    /**
     * Relación: Una evaluación pertenece a una Orden de Compra.
     * Se define como orden() para que coincida con $evaluacion->orden->proveedor
     */
    public function orden()
    {
        // Vinculamos el método 'orden' al modelo 'OrdenCompra' usando su llave correspondiente
        return $this->belongsTo(OrdenCompra::class, 'orden_compra_id');
    }

    /**
     * Relación Muchos a Muchos con Criterio
     */
    public function criterios()
    {
        return $this->belongsToMany(Criterio::class, 'evaluacion_criterio')
                    ->withPivot('puntaje_obt') 
                    ->withTimestamps();
    }
}