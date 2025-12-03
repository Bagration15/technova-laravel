<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para acceder al panel de administración.');
        }
        
        // Verificar si el usuario es admin
        if (!Auth::user()->is_admin) {
            return redirect()->route('home')->with('error', 'No tienes permisos para acceder a esta área.');
        }
        
        return $next($request);
    }
}
