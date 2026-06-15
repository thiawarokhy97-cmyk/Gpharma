<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $req, Closure $next, string ...$roles): mixed
    {
        if (!Auth()->check()) {
            return redirect()->route('login');
        }
        if (!Auth::user()->hasRole($roles)) {
            abort(403, 'Accès non autorisé');
        }
         if (!Auth::user()->hasRole($roles)) {
        abort(403, 'Accès non autorisé');
    }
        return $next($req);
       
    }
   
}
