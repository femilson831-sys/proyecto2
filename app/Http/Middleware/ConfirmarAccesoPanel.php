<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ConfirmarAccesoPanel
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $ruta = $request->route()?->getName();
        $autorizacion = $request->session()->pull('nanos_acceso_panel_una_vez');

        if ($autorizacion !== $ruta) {
            $usuario = $request->user();
            $accesoId = $request->session()->get('historial_acceso_id');

            if ($usuario && $accesoId) {
                DB::table('historial_accesos')
                    ->where('id', $accesoId)
                    ->where('usuario_id', $usuario->getAuthIdentifier())
                    ->whereNull('fecha_cierre')
                    ->update([
                        'ultima_actividad' => now(),
                        'fecha_cierre' => now(),
                    ]);
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        return $next($request);
    }
}
