<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthenticateApi
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('api_token')) {
            return redirect('/login')->with('error', 'Por favor inicia sesión primero');
        }

        return $next($request);
    }
}