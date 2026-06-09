<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Importamos el trait para el borrado lógico

class DetalleOrden extends Model
{
    use SoftDeletes; // Activamos el borrado lógico

    // Indicamos la tabla exacta en tu base de datos
    protected $table = 'detalle_orden_compras';

    // Asignación masiva permitida
    protected $fillable = [
        'orden_id',
        'material_id',
        'cantidad_material', 
        'estado_orden', 
        'precio_unitario', 
        'dia_recep', 
        'mes_recep', 
        'anio_recep'
    ];

    // Registramos la columna de SoftDeletes para el manejo correcto de fechas
    protected $dates = ['deleted_at'];

    // Relación: Cada línea de detalle pertenece a un material
    public function material()
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    // Relación: Cada línea de detalle pertenece a una orden de compra
    public function ordenCompra()
    {
        // Especificamos 'orden_id' para que apunte correctamente a la llave foránea de la tabla
        return $this->belongsTo(OrdenCompra::class, 'orden_id');
    }
}