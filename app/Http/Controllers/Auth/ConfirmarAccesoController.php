<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ConfirmarAccesoController extends Controller
{
    private function rutaPanel(Request $request, string $panel): ?string
    {
        $usuario = $request->user();

        if (!$usuario) {
            return null;
        }

        $usuario->loadMissing('rol');

        if (
            $usuario->estado !== 'activo' ||
            !$usuario->rol ||
            !(bool) $usuario->rol->estado
        ) {
            return null;
        }

        $rol = Str::slug((string) $usuario->rol->nombre);

        return match (true) {
            $panel === 'admin' && $rol === 'administrador'
                => 'admin.dashboard',

            $panel === 'pesaje' && $rol === 'personal-pesaje'
                => 'pesaje.dashboard',

            default => null,
        };
    }

    public function mostrar(Request $request)
    {
        $panel = (string) $request->query('panel', '');

        abort_unless($this->rutaPanel($request, $panel), 403);

        return response()
            ->view('auth.confirmar-acceso', compact('panel'))
            ->header('Cache-Control', 'no-store, private');
    }

    public function confirmar(Request $request)
    {
        $datos = $request->validate([
            'panel' => ['required', 'in:admin,pesaje'],
            'password' => ['required', 'string'],
        ]);

        $ruta = $this->rutaPanel($request, $datos['panel']);

        abort_unless($ruta, 403);

        if (!Hash::check(
            $datos['password'],
            (string) $request->user()->getAuthPassword()
        )) {
            return back()->withErrors([
                'password' => 'La contraseña es incorrecta.',
            ]);
        }

        $request->session()->put(
            'nanos_acceso_panel_una_vez',
            $ruta
        );

        return redirect()->route($ruta);
    }
}
