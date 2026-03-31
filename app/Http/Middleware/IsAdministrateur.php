<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdministrateur
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si l'utilisateur n'est pas connecte ou n'est pas admin
        if (!auth()->check() || !auth()->user()->isAdministrateur()) {
            // On le redirige vers la page d'accueil
            return redirect('/')->with('error', 'Acces refuse.');
        }

        return $next($request);
    }
}
