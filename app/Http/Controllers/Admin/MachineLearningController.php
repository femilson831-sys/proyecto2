<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MachineLearningController extends Controller
{
    public function index(Request $request)
    {
        $dias = (int) $request->input('dias', 7);

        if (!in_array($dias, [7, 15, 30], true)) {
            $dias = 7;
        }

        $productos = DB::table('productos')
            ->select('id', 'nombre')
            ->orderBy('nombre')
            ->get();

        $productoId = $request->filled('producto_id')
            ? (int) $request->input('producto_id')
            : null;

        $productoSeleccionado = null;
        $resultado = null;
        $error = null;

        if ($productoId !== null) {
            $productoSeleccionado = $productos->firstWhere(
                'id',
                $productoId
            );

            if (!$productoSeleccionado) {
                $error = 'El producto seleccionado no existe.';
                $productoId = null;
            } else {
                try {
                    $respuesta = Http::timeout(60)
                        ->acceptJson()
                        ->post(
                            'http://127.0.0.1:8001/predecir',
                            [
                                'producto_id' => $productoId,
                                'dias' => $dias
                            ]
                        );

                    if ($respuesta->successful()) {
                        $resultado = $respuesta->json();
                    } else {
                        $mensaje = $respuesta->json('detail');

                        $error = is_string($mensaje)
                            ? $mensaje
                            : 'FastAPI no pudo generar la predicción.';
                    }
                } catch (\Exception $e) {
                    $error = 'No se pudo conectar con FastAPI. Verifica que esté ejecutándose en el puerto 8001.';
                }
            }
        }

        return view('admin.machine-learning.index', [
            'dias' => $dias,
            'productos' => $productos,
            'productoId' => $productoId,
            'productoSeleccionado' => $productoSeleccionado,
            'resultado' => $resultado,
            'error' => $error
        ]);
    }
}
