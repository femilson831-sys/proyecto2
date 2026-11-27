<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class PersonalPesajeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        // Sin sesión activa: volver al login.
        if (!$usuario) {
            return redirect()->route('login');
        }

        // Verificar que el usuario esté activo.
        if (strtolower(trim((string) $usuario->estado)) !== 'activo') {
            abort(403, 'Tu cuenta está desactivada.');
        }

        // Cargar el rol del usuario.
        $usuario->loadMissing('rol');

        if (!$usuario->rol || !(bool) $usuario->rol->estado) {
            abort(403, 'Tu rol no está habilitado.');
        }

        // Normalizar el nombre del rol.
        $rol = Str::slug(
            trim((string) $usuario->rol->nombre)
        );

        // Permitir solamente al personal de pesaje.
        if (!in_array($rol, [
            'personal-pesaje',
            'personal-de-pesaje',
        ], true)) {
            abort(403, 'No autorizado para el área de pesaje.');
        }

        return $next($request);
    }
}
