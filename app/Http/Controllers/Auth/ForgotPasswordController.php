<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Http\Request; // 1. IMPORTANTE: Agrega esta línea para poder usar Request

class ForgotPasswordController extends Controller implements HasMiddleware
{
    use SendsPasswordResetEmails;

    public static function middleware(): array
    {
        return [
            new Middleware('guest'),
        ];
    }

    // 2. Agrega esta función para mapear 'email' a 'email_empleado'
    protected function credentials(Request $request)
    {
        return ['email_empleado' => $request->email];
    }
}