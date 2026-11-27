<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Integrar en la transacción del cobro, no durante el pesaje.
 * El método agregarPesajeAVenta() debe ejecutarse únicamente después de
 * que Caja haya validado el pago, dentro de la MISMA DB::transaction.
 */
class PesajeCajaService
{
    public function consultarEtiqueta(string $codigo): array
    {
        $etiqueta = DB::table('etiquetas_peso as e')
            ->join('pesajes as p', 'p.id', '=', 'e.pesaje_id')
            ->where('e.codigo_barra', $codigo)
            ->first(['e.id', 'e.codigo_barra', 'p.id as pesaje_id',
                'p.numero_pesaje', 'p.estado']);
        if (!$etiqueta) {
            throw ValidationException::withMessages(['codigo' => 'Etiqueta de pesaje no encontrada.']);
        }
        $detalles = DB::table('pesaje_detalles as d')
            ->join('productos as p', 'p.id', '=', 'd.producto_id')
            ->where('d.pesaje_id', $etiqueta->pesaje_id)
            ->get(['d.producto_id', 'p.nombre', 'd.peso', 'd.precio_por_unidad', 'd.importe']);
        return ['etiqueta' => $etiqueta, 'detalles' => $detalles,
            'importe_total' => round($detalles->sum('importe'), 2)];
    }

    /**
     * Ejecutar dentro del DB::transaction que confirma la venta pagada.
     * $almacenId debe ser el almacén real asociado a la caja.
     * No lanzar este método al escanear: escanear SOLO consulta la etiqueta.
     */
    public function agregarPesajeAVenta(int $ventaId, string $codigo, int $almacenId): void
    {
        $etiqueta = DB::table('etiquetas_peso as e')
            ->join('pesajes as p', 'p.id', '=', 'e.pesaje_id')
            ->where('e.codigo_barra', $codigo)
            ->select('e.id', 'e.pesaje_id', 'e.codigo_barra', 'p.estado')
            ->lockForUpdate()
            ->first();

        if (!$etiqueta || $etiqueta->estado !== 'generado') {
            throw ValidationException::withMessages([
                'codigo' => 'Etiqueta no encontrada o ya utilizada/cancelada.',
            ]);
        }

        $venta = DB::table('ventas')->where('id', $ventaId)->lockForUpdate()->first();
        if (!$venta || $venta->estado !== 'completada') {
            throw ValidationException::withMessages([
                'venta' => 'La venta debe estar confirmada y pagada para descontar stock.',
            ]);
        }

        // No registrar dos veces la misma etiqueta en una venta.
        $yaUtilizada = DB::table('ventas_detalles')->where('codigo_barra', $codigo)->exists();
        if ($yaUtilizada) {
            throw ValidationException::withMessages(['codigo' => 'La etiqueta ya fue procesada.']);
        }

        $detalles = DB::table('pesaje_detalles')
            ->where('pesaje_id', $etiqueta->pesaje_id)->orderBy('producto_id')->get();
        if ($detalles->isEmpty()) {
            throw ValidationException::withMessages(['codigo' => 'El pesaje no tiene productos.']);
        }

        foreach ($detalles as $d) {
            $stock = DB::table('inventarios')
                ->where('almacen_id', $almacenId)
                ->where('producto_id', $d->producto_id)
                ->lockForUpdate()->first();

            if (!$stock || (float) $stock->cantidad < (float) $d->peso) {
                throw ValidationException::withMessages([
                    'codigo' => 'Stock insuficiente para uno de los productos pesados.',
                ]);
            }

            DB::table('inventarios')->where('id', $stock->id)
                ->update(['cantidad' => DB::raw('cantidad - ' . number_format((float) $d->peso, 3, '.', ''))]);

            DB::table('ventas_detalles')->insert([
                'venta_id' => $ventaId,
                'producto_id' => $d->producto_id,
                'codigo_barra' => $codigo,
                'cantidad' => $d->peso,
                'precio_unitario' => $d->precio_por_unidad,
                'descuento' => 0,
                'subtotal' => $d->importe,
            ]);
        }

        DB::table('pesajes')->where('id', $etiqueta->pesaje_id)
            ->update(['estado' => 'cobrado']);
    }
}
