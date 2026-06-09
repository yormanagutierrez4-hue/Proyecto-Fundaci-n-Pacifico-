<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Empleado extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Nombre de la tabla en la base de datos.
     * @var string
     */
    protected $table = 'empleado';

    /**
     * Llave primaria de la tabla.
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Atributos que se pueden asignar de forma masiva.
     * @var array
     */
    protected $fillable = [
        'nombres_empleado',
        'apellidos_empleado',
        'cedula',
        'telefono',
        'email_empleado',
        'cargo',
        'rol',
        'contrasena',
    ];

    /**
     * Atributos que deben ocultarse en las conversiones a Array o JSON.
     * @var array
     */
    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    /**
     * Atributos que deben ser tratados como fechas para el SoftDeletes.
     * @var array
     */
    protected $dates = ['deleted_at'];

    /**
     * Indica a Laravel qué columna usar para la validación de la contraseña en Auth.
     */
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    /**
     * Indica a Laravel qué columna usar para enviar el correo de recuperación.
     */
    public function getEmailForPasswordReset()
    {
        return $this->email_empleado;
    }

    /**
     * Relación con las Órdenes de Compra (Uno a Muchos)
     */
    public function ordenesCompra()
    {
        return $this->hasMany(OrdenCompra::class, 'empleado_id', 'id');
    }
}