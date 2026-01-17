<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware{
    
public function handle(Request $request, Closure $next, string $role): Response{
       // Remplacez : if (! $request->user() || ! $request->user()->hasRole($role))
// Par :
if (! $request->user() || $request->user()->role !== $role) {
    abort(403, "Vous n'avez pas l'autorisation d'accéder à cette page.");
}


        return $next($request);
    }


}
