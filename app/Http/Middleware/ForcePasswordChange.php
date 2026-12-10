<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForcePasswordChange
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->must_change_password) {
            // Autoriser uniquement les routes de changement de mot de passe et déconnexion
            if (!$request->routeIs('password.change.*') && !$request->routeIs('logout')) {
                return redirect()->route('password.change.form')
                    ->with('warning', 'Première connexion : veuillez définir votre mot de passe personnel.');
            }
        }

        return $next($request);
    }
}
