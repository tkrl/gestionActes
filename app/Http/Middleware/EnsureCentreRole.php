<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureCentreRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('centre-etat-civil.login')->with('error', 'Veuillez vous connecter.');
        }

        $user = Auth::user();
        if (!in_array($user->role, ['centre-etat-civil', 'officier'])) {
            Auth::logout();
            return redirect()->route('home')->with('error', 'Accès non autorisé.');
        }

        return $next($request);
    }
}
