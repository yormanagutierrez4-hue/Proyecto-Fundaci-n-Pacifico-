<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Http\Request; // 1. IMPORTANTE: Agrega esta línea

class ResetPasswordController extends Controller implements HasMiddleware
{
    use ResetsPasswords;

    protected $redirectTo = '/inicio';

    public static function middleware(): array
    {
        return [
            new Middleware('guest'),
        ];
    }

    // 2. Agrega esta función para enviar las credenciales correctas a la base de datos
    protected function credentials(Request $request)
    {
        return [
            'email_empleado' => $request->email, // Aquí hacemos la magia
            'password' => $request->password,
            'password_confirmation' => $request->password_confirmation,
            'token' => $request->token,
        ];
    }
}