<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsPatient
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || auth()->user()->role !== 'patient') {
            return redirect('/')->with('error', 'Accès refusé.');
        }
        return $next($request);  // ← ligne 18 signalée
    }
}