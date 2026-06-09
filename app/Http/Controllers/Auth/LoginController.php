<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Http\Request;

class LoginController extends Controller implements HasMiddleware
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/inicio'; 


    public static function middleware(): array
    {
        return [
            // Esto reemplaza al viejo $this->middleware('guest')->except('logout')
            new Middleware('guest', except: ['logout']),
        ];
    }

    /**
     * Define el nombre de la columna que se usará para el "username".
     */
    public function username()
    {
        return 'email_empleado'; 
    }

    /**
     * El usuario ha sido autenticado.
     * Sobreescribimos este método para forzar la redirección a /inicio siempre.
     */
    protected function authenticated(Request $request, $user)
    {
        return redirect('/inicio');
    }
}