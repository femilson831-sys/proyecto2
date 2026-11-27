<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function mostrarLogin(Request $request)
    {
        if (Auth::check()) {
            $usuario = Auth::user();
            if ($usuario instanceof Usuario) {
                $ruta = $this->rutaSegunRol($usuario);
                if ($ruta !== null && Route::has($ruta)) {
                    return redirect()->route($ruta);
                }
            }
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $datos = $request->validate([
            'username' => ['required', 'string', 'max:80'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Ingrese su usuario.',
            'username.string' => 'El usuario no es válido.',
            'username.max' => 'El usuario no puede superar los 80 caracteres.',
            'password.required' => 'Ingrese su contraseña.',
            'password.string' => 'La contraseña no es válida.',
        ]);

        $credenciales = [
            'username' => trim($datos['username']),
            'password' => $datos['password'],
            'estado' => 'activo',
        ];

        // No utilizar Remember Me en los paneles de empleados.
        if (!Auth::attempt($credenciales, false)) {
            return back()->withErrors([
                'username' => 'El usuario o la contraseña son incorrectos.',
            ])->onlyInput('username');
        }

        $request->session()->regenerate();
        $usuario = Auth::user();

        if (!$usuario instanceof Usuario) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors([
                'username' => 'No se pudo identificar al usuario.',
            ]);
        }

        $rutaDestino = $this->rutaSegunRol($usuario);
        if ($rutaDestino === null || !Route::has($rutaDestino)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors([
                'username' => 'Tu rol todavía no tiene un panel habilitado. Consulta al administrador.',
            ]);
        }

        $ahora = now();
        $accesoId = DB::transaction(function () use ($usuario, $request, $ahora) {
            DB::table('usuarios')
                ->where('id', $usuario->getAuthIdentifier())
                ->update(['ultimo_login' => $ahora]);

            return DB::table('historial_accesos')->insertGetId([
                'usuario_id' => $usuario->getAuthIdentifier(),
                'fecha_ingreso' => $ahora,
                'ultima_actividad' => $ahora,
                'fecha_cierre' => null,
                'origen' => 'login',
                'ip' => $request->ip(),
                'navegador' => Str::limit((string) $request->userAgent(), 500, ''),
            ]);
        });

        $request->session()->put('historial_acceso_id', $accesoId);

        // Autoriza una única entrada inicial al dashboard después del login.
        $request->session()->put('nanos_acceso_panel_una_vez', $rutaDestino);

        return redirect()->route($rutaDestino)
            ->with('success', 'Bienvenido al sistema NANOS.');
    }

    private function rutaSegunRol(?Usuario $usuario): ?string
    {
        if ($usuario === null || strtolower(trim((string) $usuario->estado)) !== 'activo') {
            return null;
        }

        $usuario->loadMissing('rol');
        if (!$usuario->rol || !(bool) $usuario->rol->estado) {
            return null;
        }

        return match (Str::slug(trim((string) $usuario->rol->nombre))) {
            'administrador' => 'admin.dashboard',
            'personal-pesaje', 'personal-de-pesaje' => 'pesaje.dashboard',
            default => null,
        };
    }

    public function logout(Request $request)
    {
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

        return redirect()->route('login')
            ->with('success', 'Sesión cerrada correctamente.');
    }
}
