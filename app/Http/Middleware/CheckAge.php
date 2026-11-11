<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAge
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->age < 18) {
            return redirect()->route('panel')
                ->with('error', 'Acceso denegado: Debes ser mayor de edad')
                ->with('message', 'Acceso denegado: Debes ser mayor de edad');
        }

        return $next($request);
    }
}
