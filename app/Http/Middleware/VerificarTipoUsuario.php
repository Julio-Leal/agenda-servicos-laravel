<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarTipoUsuario
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(
        Request $request, 
        Closure $next, 
        string $tipoPermitido
    ): Response
    {
        $tipoUsuario = $request->user()->tipo;
        if($tipoUsuario !== $tipoPermitido) {
            abort(403);
        } 
        return $next($request);
    }
}
