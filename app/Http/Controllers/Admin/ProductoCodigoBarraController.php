<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoCodigoBarraController extends Controller
{
    public function show(Request $request, Producto $producto)
    {
        $codigos = $producto->codigosBarras()->orderByDesc('es_principal')->get();
        $codigoId = $request->query('codigo');
        $seleccionado = $codigoId !== null
            ? $codigos->firstWhere('id', $codigoId)
            : $codigos->first();

        if ($codigoId !== null && !$seleccionado) {
            abort(404, 'El código no pertenece a este producto.');
        }

        return view('admin.productos.codigo-barra', [
            'producto' => $producto,
            'codigos' => $codigos,
            'seleccionado' => $seleccionado,
        ]);
    }
}
