<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateSante
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier que l'utilisateur est authentifié et a le rôle 'sante'
        if (!auth()->check() || auth()->user()->role !== 'sante') {
            return redirect()->route('centre-sante.login')
                ->with('error', 'Vous devez être connecté en tant que centre de santé.');
        }

        return $next($request);
    }
}
