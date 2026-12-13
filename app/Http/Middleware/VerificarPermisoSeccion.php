<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;

class VerificarPermisoSeccion
{
    public function handle(Request $request, Closure $next, string $seccion): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = Auth::user();

        if(!$usuario || !$usuario->tienePermiso($seccion)){
            abort(403, 'No tenés permisos para acceder a esta sección');
        }

        return $next($request);
    }
}
