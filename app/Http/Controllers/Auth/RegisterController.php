<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Empleado; // <-- Usamos tu modelo Empleado
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class RegisterController extends Controller implements HasMiddleware
{
    use RegistersUsers;

    /**
     * A dónde redirigir a los usuarios después de registrarse.
     */
    protected $redirectTo = '/inicio';

    /**
     * Define los middlewares para este controlador
     */
    public static function middleware(): array
    {
        return [
            new Middleware('guest'),
        ];
    }

    /**
     * Validador para los datos de registro entrantes basándonos en tu migración.
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'nombres_empleado'   => ['required', 'string', 'max:255'],
            'apellidos_empleado' => ['required', 'string', 'max:255'],
            'cedula'             => ['required', 'string', 'max:20', 'unique:empleado,cedula'],
            'email_empleado'     => ['required', 'string', 'email', 'max:255', 'unique:empleado,email_empleado'],
            'telefono'           => ['nullable', 'string', 'max:20'],
            'cargo'              => ['required', 'string', 'max:255'],
            'rol'                => ['required', 'string', 'max:255'],
            'contrasena'           => ['required', 'string', 'min:8', 'confirmed'], // El HTML envía 'password' y 'password_confirmation'
        ]);
    }

    /**
     * Crea la fila en la tabla 'empleado' con todos tus campos personalizados.
     */
    protected function create(array $data)
    {
        return Empleado::create([
            'nombres_empleado'   => $data['nombres_empleado'],
            'apellidos_empleado' => $data['apellidos_empleado'],
            'cedula'             => $data['cedula'],
            'email_empleado'     => $data['email_empleado'],
            'telefono'           => $data['telefono'] ?? null,
            'cargo'              => $data['cargo'],
            'rol'                => $data['rol'],
            'contrasena'         => Hash::make($data['contrasena']), // Se encripta y se guarda en 'contrasena'
        ]);
    }
}