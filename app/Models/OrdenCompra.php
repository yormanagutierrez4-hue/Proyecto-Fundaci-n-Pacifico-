<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 

class OrdenCompra extends Model
{
    use SoftDeletes; 

    protected $table = 'orden_compra';
    
    protected $fillable = [
        'codigo_orden', 
        'fecha_emision', 
        'dia_emision', 
        'mes_emision', 
        'anio_emision',
        'total_orden', 
        'estado_orden', 
        'terminos_condiciones', 
        'documentacion_tecnica',
        'empleado_id', 
        'proveedor_id'
    ];

    protected $dates = ['deleted_at']; 

    protected static function booted()
    {
        static::deleted(function ($orden) {
            $orden->detalles()->delete(); 
        });

        static::restored(function ($orden) {
            $orden->detalles()->restore(); 
        });
    }

    // Relación hacia el proveedor (Permite hacer: orden->proveedor)
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    // Relación hacia el empleado
    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    // Relación hacia los detalles
    public function detalles()
    {
        return $this->hasMany(DetalleOrden::class, 'orden_id');
    }

    // Relación hacia la evaluación (Permite hacer: orden->evaluacion)
    public function evaluacion()
    {
        return $this->hasOne(Evaluacion::class, 'orden_compra_id');
    }
}