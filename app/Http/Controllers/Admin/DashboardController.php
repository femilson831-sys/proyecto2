<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Carbon;
use Throwable;

class DashboardController extends Controller
{
    private function columns(string $table): array
    {
        try { return Schema::hasTable($table) ? Schema::getColumnListing($table) : []; }
        catch (Throwable $e) { report($e); return []; }
    }

    private function field(array $columns, array $options): ?string
    {
        foreach ($options as $option) if (in_array($option, $columns, true)) return $option;
        return null;
    }

    // CAST compatible con MySQL (XAMPP) y PostgreSQL
    private function textType(): string
    {
        return DB::getDriverName() === 'mysql' ? 'CHAR' : 'TEXT';
    }

    private function notCancelled(string $col): string
    {
        return "LOWER(CAST($col AS {$this->textType()})) NOT IN ('anulada','anulado','cancelada','cancelado','rechazada','rechazado')";
    }

    private function countRows(string $table, ?string $field = null, mixed $value = null): ?int
    {
        $columns = $this->columns($table);
        if (!$columns || ($field && !in_array($field, $columns, true))) return null;
        try {
            $query = DB::table($table);
            if ($field) $query->where($field, $value);
            return $query->count();
        } catch (Throwable $e) { report($e); return null; }
    }

    private function base(string $table, array $columns)
    {
        $query = DB::table($table);
        if (in_array('estado', $columns, true)) {
            $query->where(function ($q) {
                $q->whereNull('estado')->orWhereRaw($this->notCancelled('estado'));
            });
        }
        return $query;
    }

    private function amounts(string $table, array $amountFields, array $dateFields): array
    {
        $empty = ['today'=>null,'month'=>null,'count_today'=>null,'count_month'=>null,'series'=>null,'latest'=>[]];
        $columns = $this->columns($table);
        $amount = $this->field($columns, $amountFields);
        $date = $this->field($columns, $dateFields);
        if (!$amount || !$date) return $empty;
        try {
            $base = $this->base($table, $columns);
            $today = Carbon::today();
            $monthStart = Carbon::now()->startOfMonth();
            $monthEnd = Carbon::now()->endOfMonth();
            $series = [];
            for ($i = 6; $i >= 0; $i--) {
                $day = $today->copy()->subDays($i);
                $series[] = ['label'=>$day->format('d/m'), 'value'=>round((float) (clone $base)->whereDate($date, $day)->sum($amount),2)];
            }
            $latest = (clone $base)->orderByDesc($date)->limit(5)->get()->map(function ($item) use ($amount, $date) {
                return ['id'=>$item->id ?? null,'amount'=>(float)($item->{$amount} ?? 0),'date'=>(string)($item->{$date} ?? '')];
            })->all();
            return [
                'today'=>(float)(clone $base)->whereDate($date,$today)->sum($amount),
                'month'=>(float)(clone $base)->whereBetween($date,[$monthStart,$monthEnd])->sum($amount),
                'count_today'=>(clone $base)->whereDate($date,$today)->count(),
                'count_month'=>(clone $base)->whereBetween($date,[$monthStart,$monthEnd])->count(),
                'series'=>$series,'latest'=>$latest,
            ];
        } catch (Throwable $e) { report($e); return $empty; }
    }

    // Serie de los últimos 6 meses
    private function monthly(string $table, array $amountFields, array $dateFields): ?array
    {
        $columns = $this->columns($table);
        $amount = $this->field($columns, $amountFields);
        $date = $this->field($columns, $dateFields);
        if (!$amount || !$date) return null;
        try {
            $base = $this->base($table, $columns);
            $out = [];
            for ($i = 5; $i >= 0; $i--) {
                $m = Carbon::now()->startOfMonth()->subMonthsNoOverflow($i);
                $out[] = [
                    'label' => ucfirst($m->translatedFormat('M')),
                    'value' => round((float)(clone $base)->whereBetween($date, [$m->copy()->startOfMonth(), $m->copy()->endOfMonth()])->sum($amount), 2),
                ];
            }
            return $out;
        } catch (Throwable $e) { report($e); return null; }
    }

    // Top 5 productos más vendidos del mes (por cantidad)
    private function topProducts(): ?array
    {
        $details = $this->columns('detalle_ventas');
        $sales = $this->columns('ventas');
        $products = $this->columns('productos');
        $qty = $this->field($details, ['cantidad','cantidad_vendida']);
        $name = $this->field($products, ['nombre','nombre_producto','descripcion']);
        $date = $this->field($sales, ['fecha_venta','fecha','created_at']);
        if (!$qty || !$name || !$date || !in_array('venta_id',$details,true) || !in_array('producto_id',$details,true)) return null;
        try {
            $q = DB::table('detalle_ventas as dv')
                ->join('ventas as v','v.id','=','dv.venta_id')
                ->join('productos as p','p.id','=','dv.producto_id')
                ->whereBetween('v.'.$date,[now()->startOfMonth(),now()->endOfMonth()]);
            if (in_array('estado',$sales,true)) {
                $q->where(function($x){ $x->whereNull('v.estado')->orWhereRaw($this->notCancelled('v.estado')); });
            }
            $rows = $q->selectRaw('p.'.$name.' as nombre, SUM(dv.'.$qty.') as total')
                ->groupBy('p.id','p.'.$name)->orderByDesc('total')->limit(5)->get();
            if ($rows->isEmpty()) return null;
            return $rows->map(fn($r)=>['label'=>(string)$r->nombre,'value'=>(float)$r->total])->all();
        } catch (Throwable $e) { report($e); return null; }
    }

    // Costo de mercadería vendida: solo si existe un costo histórico por línea en detalle_ventas.
    private function costOfGoodsSold(): ?float
    {
        $details = $this->columns('detalle_ventas');
        $sales = $this->columns('ventas');
        $cost = $this->field($details, ['costo_unitario','precio_compra_unitario','costo_compra_unitario']);
        $qty = $this->field($details, ['cantidad','cantidad_vendida']);
        $date = $this->field($sales, ['fecha_venta','fecha','created_at']);
        if (!$cost || !$qty || !$date || !in_array('venta_id',$details,true) || !in_array('id',$sales,true)) return null;
        try {
            $query = DB::table('detalle_ventas as dv')->join('ventas as v','v.id','=','dv.venta_id')
                ->whereBetween('v.'.$date,[now()->startOfMonth(),now()->endOfMonth()]);
            if (in_array('estado',$sales,true)) {
                $query->where(function($q){ $q->whereNull('v.estado')->orWhereRaw($this->notCancelled('v.estado')); });
            }
            return (float)$query->selectRaw('COALESCE(SUM(dv.'.$cost.' * dv.'.$qty.'), 0) AS costo')->value('costo');
        } catch (Throwable $e) { report($e); return null; }
    }

    public function index()
    {
        $sales = $this->amounts('ventas', ['total','total_venta','monto_total','importe_total'], ['fecha_venta','fecha','created_at']);
        $purchases = $this->amounts('compras', ['total','total_compra','monto_total','importe_total'], ['fecha_compra','fecha','created_at']);
        $cost = $this->costOfGoodsSold();
        $grossProfit = $sales['month'] !== null && $cost !== null ? $sales['month'] - $cost : null;
        $cashDifference = $sales['month'] !== null && $purchases['month'] !== null ? $sales['month'] - $purchases['month'] : null;

        $monthly = [
            'ventas'  => $this->monthly('ventas', ['total','total_venta','monto_total','importe_total'], ['fecha_venta','fecha','created_at']),
            'compras' => $this->monthly('compras', ['total','total_compra','monto_total','importe_total'], ['fecha_compra','fecha','created_at']),
        ];

        $stats = [
            'productos'=>$this->countRows('productos'),
            'empleados'=>$this->countRows('empleados'),
            'usuarios'=>$this->countRows('usuarios'),
            'proveedores'=>$this->countRows('proveedores'),
            'almacenes'=>$this->countRows('almacenes'),
            'alertas'=>$this->countRows('alertas','estado','pendiente'),
        ];

        $alerts = [];
        $columns = $this->columns('alertas');
        $date = $this->field($columns,['created_at','fecha_creacion','fecha']);
        if ($date) {
            try {
                foreach (DB::table('alertas')->orderByDesc($date)->limit(5)->get() as $item) {
                    $alerts[] = ['title'=>(string)($item->titulo ?? $item->tipo ?? 'Alerta'),
                        'description'=>(string)($item->mensaje ?? $item->descripcion ?? 'Revisar alerta'),
                        'date'=>(string)($item->{$date} ?? '')];
                }
            } catch (Throwable $e) { report($e); }
        }

        $routes = [
            ['name'=>'Productos','desc'=>'Catálogo y precios','route'=>'admin.productos.index','icon'=>'package'],
            ['name'=>'Inventario','desc'=>'Existencias y entradas','route'=>'admin.inventario.index','icon'=>'boxes'],
            ['name'=>'Almacenes','desc'=>'Ubicaciones','route'=>'admin.almacenes.index','icon'=>'warehouse'],
            ['name'=>'Proveedores','desc'=>'Abastecimiento','route'=>'admin.proveedores.index','icon'=>'truck'],
            ['name'=>'Cajas','desc'=>'Turnos y caja','route'=>'admin.cajas.index','icon'=>'wallet'],
            ['name'=>'Reportes','desc'=>'Informes del negocio','route'=>'admin.reportes.index','icon'=>'chart'],
            ['name'=>'Alertas','desc'=>'Pendientes','route'=>'admin.alertas.index','icon'=>'bell'],
            ['name'=>'Configuración','desc'=>'Datos del negocio','route'=>'admin.configuraciones.index','icon'=>'settings'],
        ];

        return view('admin.dashboard', [
            'sales'=>$sales,'purchases'=>$purchases,'grossProfit'=>$grossProfit,'costOfGoodsSold'=>$cost,
            'cashDifference'=>$cashDifference,'stats'=>$stats,'alerts'=>$alerts,
            'monthly'=>$monthly,'topProducts'=>$this->topProducts(),
            'links'=>array_values(array_filter($routes,fn($r)=>Route::has($r['route']))),
        ]);
    }
}