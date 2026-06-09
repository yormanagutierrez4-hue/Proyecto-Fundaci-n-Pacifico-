<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 

class Proveedor extends Model
{
    use HasFactory, SoftDeletes; 

    // Usar el nombre exacto de la tabla en tu base de datos
    protected $table = 'proveedor'; 

    protected $fillable = [
        'razon_social', 
        'telefono_proveedor', 
        'correo_proveedor', 
        'rif', 
        'direccion'
    ];

    /**
     * Relación Muchos a Muchos con Material
     */
    public function materiales()
    {
        return $this->belongsToMany(
            Material::class, 
            'proveedor_material', 
            'proveedor_id', 
            'material_id'
        )->withPivot('precio_actual'); 
    } 

    /**
     * Relación Uno a Muchos con Evaluación
     */
    public function evaluaciones()
    {
        return $this->hasMany(Evaluacion::class);
    }

    /**
     * Relación Uno a Muchos con OrdenCompra
     */
    public function ordenes()
    {
        // Un proveedor tiene muchas órdenes de compra
        return $this->hasMany(OrdenCompra::class, 'proveedor_id');
    }
}