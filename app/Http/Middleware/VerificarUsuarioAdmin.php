<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

class VerificarUsuarioAdmin
{
    private const SECCIONES_PANEL = [
        'productos' => ['nombre' => 'Productos', 'ruta' => 'admin.productos.index'],
        'categorias' => ['nombre' => 'Categorías', 'ruta' => 'admin.categorias.index'],
        'marcas' => ['nombre' => 'Marcas', 'ruta' => 'admin.marcas.index'],
        'comentarios' => ['nombre' => 'Comentarios', 'ruta' => 'admin.comentarios.index'],
        'usuarios' => ['nombre' => 'Usuarios', 'ruta' => 'admin.usuarios.index'],
        'perfiles' => ['nombre' => 'Perfiles', 'ruta' => 'admin.perfiles.index']
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if(!Auth::check()){
            return redirect()->guest(route('login'))->with('error', 'Debes inciar sesión para acceder al panel');
        }

        /** @var Usuario $usuario */
        $usuario = Auth::user();
        $usuario->loadMissing('perfil.secciones');

        if (!$usuario->puedeAccederAlPanel()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
            ->with('error', 'Tu cuenta está inactiva o no tiene un perfil habilitado');
        }

        $clavesPermitidas = $usuario->perfil->secciones->pluck('clave')->all();

        $menuAdmin = array_filter(
            self::SECCIONES_PANEL,
            fn ($item, $clave) => in_array($clave, $clavesPermitidas, true) && Route::has($item['ruta']),
            ARRAY_FILTER_USE_BOTH
        );

        View::share('menuAdmin', $menuAdmin);

        return $next($request);
    }
}
