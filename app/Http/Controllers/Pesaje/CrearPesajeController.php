<?php

namespace App\Http\Controllers\Pesaje;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * NANOS · Crear pesaje.
 *
 * Regla de negocio:
 *   - Un pesaje = un producto = una etiqueta con código de barras.
 *   - El pesaje NO vende, NO cobra y NO descuenta existencias.
 *   - La venta y el descuento ocurren en Caja al escanear la etiqueta.
 */
class CrearPesajeController extends Controller
{
    /* -----------------------------------------------------------------
     |  CREATE
     | ----------------------------------------------------------------- */

    public function create(): View
    {
        return view('pesaje.create', [
            'productos' => $this->productosDisponibles(),
            // La vista nueva no usa balanza ni cliente, pero se mantienen
            // las variables para no romper vistas heredadas.
            'balanzas' => collect(),
            'clientes' => collect(),
        ]);
    }

    /* -----------------------------------------------------------------
     |  STORE
     | ----------------------------------------------------------------- */

    public function store(Request $request): RedirectResponse
    {
        $usuario = $request->user();
        abort_unless($usuario, 401);

        // Acepta dos formas:
        //   A) producto_id + peso                     (vista nueva)
        //   B) detalles[0][producto_id] + [peso]      (vista anterior)
        // En ambos casos se exige exactamente UN producto.
        $datos = $request->validate([
            'cliente_autoriza' => ['required', 'accepted'],

            'producto_id' => ['required_without:detalles', 'nullable', 'integer', 'exists:productos,id'],
            'peso'        => ['required_without:detalles', 'nullable', 'numeric', 'min:0.001', 'max:99999.999', 'decimal:0,3'],

            'detalles'            => ['required_without:producto_id', 'nullable', 'array', 'size:1'],
            'detalles.*.producto_id' => ['required', 'integer', 'exists:productos,id'],
            'detalles.*.peso'        => ['required', 'numeric', 'min:0.001', 'max:99999.999', 'decimal:0,3'],
        ], [
            'cliente_autoriza.accepted' => 'El cliente debe autorizar el peso y el importe.',
            'detalles.size'             => 'Cada etiqueta permite un solo producto. Registra los demás por separado.',
            'detalles.*.peso.min'       => 'El peso debe ser mayor que cero.',
            'detalles.*.peso.decimal'   => 'El peso admite como máximo tres decimales.',
            'peso.min'                  => 'El peso debe ser mayor que cero.',
            'peso.decimal'              => 'El peso admite como máximo tres decimales.',
        ]);

        // Normaliza a un único ítem.
        if (!empty($datos['detalles'])) {
            $item = array_values($datos['detalles'])[0];
        } else {
            $item = [
                'producto_id' => $datos['producto_id'],
                'peso'        => $datos['peso'],
            ];
        }

        // Catálogo consultado una sola vez; la transacción solo escribe.
        $catalogo = $this->productosDisponibles();

        $resultado = DB::transaction(function () use ($item, $usuario, $catalogo): array {
            // Revalidación de precio y elegibilidad en el servidor.
            $producto = $catalogo->firstWhere('id', (int) $item['producto_id']);

            if (!$producto) {
                throw ValidationException::withMessages([
                    'producto_id' => 'El producto no está habilitado para pesaje o no tiene precio vigente.',
                ]);
            }

            $peso    = round((float) $item['peso'], 3);
            $precio  = round((float) $producto['precio'], 2);
            $importe = round($peso * $precio, 2);

            if ($peso < 0.001) {
                throw ValidationException::withMessages([
                    'peso' => 'El peso debe ser mayor que cero.',
                ]);
            }

            if ($importe > 9999999999.99) {
                throw ValidationException::withMessages([
                    'peso' => 'El importe supera el valor máximo permitido.',
                ]);
            }

            // Identificador legible + ULID (ordenable, sin colisiones).
            $numero = 'PSJ-' . now()->format('YmdHis') . '-' . Str::ulid();

            $pesajeId = DB::table('pesajes')->insertGetId([
                'numero_pesaje'  => $numero,
                'balanza_id'     => null,
                'cliente_id'     => null,
                'usuario_id'     => $usuario->getAuthIdentifier(),
                'fecha'          => now(),
                'peso_total'     => number_format($peso, 3, '.', ''),
                'unidad_peso_id' => $producto['unidad_id'],
                'estado'         => 'generado',
            ]);

            DB::table('pesaje_detalles')->insert([
                'pesaje_id'         => $pesajeId,
                'producto_id'       => $producto['id'],
                'peso'              => number_format($peso, 3, '.', ''),
                'precio_por_unidad' => number_format($precio, 2, '.', ''),
                'importe'           => number_format($importe, 2, '.', ''),
            ]);

            // Código de barras estable: NP + ID con 12 dígitos.
            $codigoBarra = 'NP' . str_pad((string) $pesajeId, 12, '0', STR_PAD_LEFT);

            DB::table('etiquetas_peso')->insert([
                'pesaje_id'        => $pesajeId,
                'codigo_barra'     => $codigoBarra,
                'fecha_generacion' => now(),
            ]);

            // NO tocar inventario ni ventas aquí.
            return [
                'id'            => $pesajeId,
                'numero'        => $numero,
                'productos'     => 1,
                'peso_total'    => number_format($peso, 3, '.', ''),
                'importe_total' => number_format($importe, 2, '.', ''),
                'codigo_barra'  => $codigoBarra,
                'producto'      => $producto['nombre'],
            ];
        });

        return redirect()
            ->route('pesaje.create')
            ->with('pesaje_creado', $resultado);
    }

    /* -----------------------------------------------------------------
     |  IMPRIMIR
     | ----------------------------------------------------------------- */

    public function imprimir(Request $request, int $pesaje): View
    {
        $usuario = $request->user();
        abort_unless($usuario, 401);

        $cabecera = DB::table('pesajes')
            ->where('id', $pesaje)
            ->where('usuario_id', $usuario->getAuthIdentifier())
            ->first();

        abort_if(!$cabecera, 404, 'Pesaje no encontrado.');

        $etiqueta = DB::table('etiquetas_peso')
            ->where('pesaje_id', $pesaje)
            ->first();

        abort_if(!$etiqueta, 404, 'El pesaje no tiene etiqueta.');
        abort_if(trim((string) ($etiqueta->codigo_barra ?? '')) === '', 409, 'La etiqueta no tiene código de barras.');

        $detalles = DB::table('pesaje_detalles as d')
            ->join('productos as p', 'p.id', '=', 'd.producto_id')
            ->where('d.pesaje_id', $pesaje)
            ->orderBy('d.id')
            ->get([
                'p.nombre', 'p.codigo_interno', 'd.peso',
                'd.precio_por_unidad', 'd.importe',
            ]);

        abort_unless(
            $detalles->count() === 1,
            409,
            'La etiqueta debe corresponder a un solo producto.'
        );

        if (!class_exists(\Picqer\Barcode\BarcodeGeneratorSVG::class)) {
            abort(500, 'Falta instalar picqer/php-barcode-generator.');
        }

        $generador = new \Picqer\Barcode\BarcodeGeneratorSVG();
        $codigoSvg = $generador->getBarcode(
            (string) $etiqueta->codigo_barra,
            $generador::TYPE_CODE_128,
            2,
            65
        );

        return view('pesaje.etiqueta', compact(
            'cabecera', 'etiqueta', 'detalles', 'codigoSvg'
        ));
    }

    /* -----------------------------------------------------------------
     |  CATÁLOGO DE PRODUCTOS PESABLES
     | ----------------------------------------------------------------- */

    /**
     * Devuelve los productos activos, con `tipos_producto.permite_pesaje = 1`,
     * unidad habilitada y un precio de venta vigente > 0.
     *
     * @return Collection<int, array{
     *     id:int, nombre:string, codigo:string, categoria:string,
     *     unidad_id:int, unidad:string, precio:string, imagen:?string
     * }>
     */
    private function productosDisponibles(): Collection
    {
        $ahora = now();

        // Precio vigente por producto: el más reciente gana.
        $precios = DB::table('productos_precios')
            ->where('estado', 1)
            ->whereNotNull('precio_venta')
            ->where('precio_venta', '>', 0)
            ->where('fecha_inicio', '<=', $ahora)
            ->where(function ($q) use ($ahora): void {
                $q->whereNull('fecha_fin')->orWhere('fecha_fin', '>', $ahora);
            })
            ->orderByDesc('fecha_inicio')
            ->orderByDesc('id')
            ->get(['producto_id', 'precio_venta'])
            ->unique('producto_id')
            ->keyBy('producto_id');

        if ($precios->isEmpty()) {
            return collect();
        }

        return DB::table('productos as p')
            ->join('tipos_producto as tp', 'tp.id', '=', 'p.tipo_producto_id')
            ->join('unidades_medida as um', 'um.id', '=', 'p.unidad_medida_id')
            ->leftJoin('categorias as cat', 'cat.id', '=', 'p.categoria_id')
            ->where('p.estado', 'activo')
            ->where('tp.permite_pesaje', 1)
            ->where('um.estado', 1)
            ->whereIn('p.id', $precios->keys())
            ->orderBy('p.nombre')
            ->get([
                'p.id', 'p.nombre', 'p.codigo_interno',
                'p.unidad_medida_id', 'p.imagen',
                'um.abreviatura', 'cat.nombre as categoria',
            ])
            ->map(function ($p) use ($precios): ?array {
                $precio = $precios->get($p->id);
                if (!$precio) {
                    return null;
                }

                return [
                    'id'        => (int) $p->id,
                    'nombre'    => (string) $p->nombre,
                    'codigo'    => (string) $p->codigo_interno,
                    'categoria' => (string) ($p->categoria ?? 'Sin categoría'),
                    'unidad_id' => (int) $p->unidad_medida_id,
                    'unidad'    => (string) $p->abreviatura,
                    'precio'    => number_format((float) $precio->precio_venta, 2, '.', ''),
                    'imagen'    => $this->imagenProducto($p->imagen),
                ];
            })
            ->filter()
            ->values();
    }

    /* -----------------------------------------------------------------
     |  IMAGEN DEL PRODUCTO
     | ----------------------------------------------------------------- */

    /**
     * Convierte el valor de `productos.imagen` en una URL pública.
     *
     * Casos aceptados:
     *   - "harina.jpg"                       → public/productos/harina.jpg
     *   - "productos/harina.jpg"             → public/productos/harina.jpg
     *   - "public/productos/harina.jpg"      → public/productos/harina.jpg
     *   - "storage/productos/harina.jpg"     → storage/app/public/productos/…
     *   - "storage/app/public/..."           → storage/app/public/…
     *   - "uploads/..."                      → public/uploads/…
     *
     * Casos rechazados: rutas externas, esquemas, `..`, caracteres no imprimibles.
     */
    private function imagenProducto(?string $valor): ?string
    {
        $ruta = trim(str_replace('\\', '/', (string) $valor));
        if ($ruta === '') {
            return null;
        }

        // Bloquea `..`, esquemas (`http:`, `javascript:`, `data:`, `file:`)
        // y rutas que empiezan por `//` (protocol-relative).
        if (str_contains($ruta, '..')
            || str_contains($ruta, ':')
            || str_starts_with($ruta, '//')
            || preg_match('/[\x00-\x1f\x7f]/', $ruta)) {
            return null;
        }

        $ruta = ltrim($ruta, '/');

        // Normaliza prefijos conocidos.
        if (str_starts_with($ruta, 'public/storage/')) {
            $ruta = substr($ruta, strlen('public/'));
        } elseif (str_starts_with($ruta, 'storage/app/public/')) {
            $ruta = 'storage/' . substr($ruta, strlen('storage/app/public/'));
        } elseif (str_starts_with($ruta, 'public/')) {
            $ruta = substr($ruta, strlen('public/'));
        } elseif (!str_starts_with($ruta, 'storage/')
               && !str_starts_with($ruta, 'uploads/')
               && !str_starts_with($ruta, 'productos/')) {
            // Por defecto: public/productos/
            $ruta = 'productos/' . $ruta;
        }

        // Extensión permitida (defensa contra archivos ejecutables).
        $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'];
        $ext = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));
        if (!in_array($ext, $permitidas, true)) {
            return null;
        }

        return asset($ruta);
    }
}