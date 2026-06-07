<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    /** @use HasFactory<\Database\Factories\ProveedorFactory> */
    use HasFactory;

    // 1. Evita que busque "proveedors" (usa el nombre exacto de tu migración/BD)
    protected $table = 'proveedor'; 

    // 2. IMPORTANTE: Tu clave primaria personalizada según tu diagrama
    protected $primaryKey = 'ID_proveedor';

    // 3. Campos que se pueden llenar desde el formulario (sin 'tipo_material')
    protected $fillable = [
        'razon_social', 
        'telefono_proovedor', // Revisa si en tu migración lo escribiste con doble 'o' o normal
        'correo_proveedor', 
        'rif', 
        'direccion'
    ];

    /**
     * Relación Muchos a Muchos con Material
     */
    public function materiales()
    {
        /* * Al usar belongsToMany con IDs personalizados, el orden de los parámetros es:
         * 1. El Modelo con el que te relacionas (Material)
         * 2. El nombre exacto de la tabla pivote/intermedia
         * 3. La clave foránea de ESTE modelo (Proveedor) en la tabla pivote
         * 4. La clave foránea del OTRO modelo (Material) en la tabla pivote
         */
        return $this->belongsToMany(
            Material::class, 
            'proveedor_material', 
            'ID_proveedor', 
            'ID_material'
        );
    }
}