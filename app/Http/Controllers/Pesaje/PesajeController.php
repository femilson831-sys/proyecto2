<?php

namespace App\Http\Controllers\Pesaje;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PesajeController extends Controller
{
    /**
     * Dashboard del operador de pesaje.
     */
    public function dashboard(Request $request): View
    {
        $usuarioId = (int) $request->user()->getAuthIdentifier();

        $resumen = [
            'hoy'       => DB::table('pesajes')
                ->where('usuario_id', $usuarioId)
                ->whereDate('fecha', today())
                ->count(),

            'mes'       => DB::table('pesajes')
                ->where('usuario_id', $usuarioId)
                ->whereMonth('fecha', now()->month)
                ->whereYear('fecha', now()->year)
                ->count(),

            'etiquetas' => DB::table('etiquetas_peso')
                ->join('pesajes', 'pesajes.id', '=', 'etiquetas_peso.pesaje_id')
                ->where('pesajes.usuario_id', $usuarioId)
                ->whereMonth('etiquetas_peso.fecha_generacion', now()->month)
                ->whereYear('etiquetas_peso.fecha_generacion', now()->year)
                ->count(),

            'total'     => (float) DB::table('pesaje_detalles as d')
                ->join('pesajes as p', 'p.id', '=', 'd.pesaje_id')
                ->where('p.usuario_id', $usuarioId)
                ->whereMonth('p.fecha', now()->month)
                ->whereYear('p.fecha', now()->year)
                ->sum('d.importe'),
        ];

        return view('pesaje.dashboard', compact('resumen'));
    }

    /**
     * Historial de pesajes del operador autenticado.
     * Cada fila corresponde a un pesaje (un producto por etiqueta).
     */
    public function index(Request $request): View
    {
        $usuarioId = (int) $request->user()->getAuthIdentifier();
        $busqueda  = trim((string) $request->query('q', ''));
        $fecha     = trim((string) $request->query('fecha', ''));

        $query = DB::table('pesajes as p')
            ->join('pesaje_detalles as d', 'd.pesaje_id', '=', 'p.id')
            ->join('productos as pr', 'pr.id', '=', 'd.producto_id')
            ->leftJoin('etiquetas_peso as e', 'e.pesaje_id', '=', 'p.id')
            ->where('p.usuario_id', $usuarioId)
            ->select([
                'p.id',
                'p.numero_pesaje',
                'p.fecha',
                'p.peso_total',
                'd.peso',
                'd.precio_por_unidad',
                'd.importe',
                'pr.nombre as producto',
                'pr.codigo_interno as codigo',
                'e.codigo_barra',
            ]);

        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            $query->where(function ($q) use ($like): void {
                $q->where('p.numero_pesaje', 'ilike', $like)
                  ->orWhere('pr.nombre', 'ilike', $like)
                  ->orWhere('pr.codigo_interno', 'ilike', $like)
                  ->orWhere('e.codigo_barra', 'ilike', $like);
            });
        }

        if ($fecha !== '') {
            $query->whereDate('p.fecha', $fecha);
        }

        $pesajes = $query
            ->orderByDesc('p.id')
            ->paginate(20)
            ->withQueryString();

        return view('pesaje.historial', [
            'pesajes'  => $pesajes,
            'busqueda' => $busqueda,
            'fecha'    => $fecha,
        ]);
    }
}