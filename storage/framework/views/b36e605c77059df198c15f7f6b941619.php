

<?php $__env->startSection('content'); ?>
<?php
    $dias = in_array((int) ($dias ?? 7), [7, 15, 30], true) ? (int) $dias : 7;
    $productos = $productos ?? collect();
    $productoId = $productoId ?? null;
    $productoSeleccionado = $productoSeleccionado ?? null;
    $resultado = $resultado ?? null;
    $error = $error ?? null;
    $filas = [];

    foreach (($resultado['predicciones'] ?? []) as $item) {
        if (!isset($item['fecha'], $item['cantidad_predicha']) || !is_numeric($item['cantidad_predicha'])) continue;
        try { $fecha = \Carbon\Carbon::parse($item['fecha']); } catch (\Throwable $e) { continue; }
        $filas[] = [
            'fecha' => $fecha->toDateString(),
            'corta' => $fecha->locale('es')->isoFormat('DD MMM'),
            'dia' => ucfirst($fecha->locale('es')->isoFormat('dddd')),
            'cantidad' => max(0, (float) $item['cantidad_predicha']),
            'minimo' => isset($item['minimo']) && is_numeric($item['minimo']) ? max(0, (float) $item['minimo']) : null,
            'maximo' => isset($item['maximo']) && is_numeric($item['maximo']) ? max(0, (float) $item['maximo']) : null,
            'finde' => $fecha->isWeekend(),
        ];
    }

    $hayDatos = count($filas) > 0;
    $total = array_sum(array_column($filas, 'cantidad'));
    $promedio = $hayDatos ? $total / count($filas) : 0;
    $mayor = $hayDatos ? collect($filas)->sortByDesc('cantidad')->first() : null;
    $menor = $hayDatos ? collect($filas)->sortBy('cantidad')->first() : null;
    $maximo = max(1, $mayor['cantidad'] ?? 1);
    $evaluacion = $resultado['evaluacion'] ?? null;
    $intervalo = $resultado['intervalo'] ?? null;
    $comparacion = $resultado['comparacion'] ?? [];
    $modelo = $resultado['modelo'] ?? 'Random Forest';
    $patron = [];
    foreach ($filas as $fila) {
        $clave = $fila['dia'];
        $patron[$clave]['suma'] = ($patron[$clave]['suma'] ?? 0) + $fila['cantidad'];
        $patron[$clave]['n'] = ($patron[$clave]['n'] ?? 0) + 1;
    }
    $patron = collect($patron)->map(fn ($v) => $v['suma'] / $v['n'])->all();
    $maxPatron = max(1, $patron ? max($patron) : 1);
    $ordenDias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
    $acumulado = 0;
?>

<style>
.nanos-ml{--bg:#0b0d10;--surface:#12151a;--surface2:#171b21;--border:#242a32;--text:#f1f4f7;--muted:#8b95a1;--accent:#d6ff64;--cyan:#6fd8e4;--orange:#ffb877;background:var(--bg);color:var(--text);border-radius:20px;padding:clamp(16px,2.5vw,32px);font-family:Inter,system-ui,-apple-system,'Segoe UI',sans-serif;min-height:80vh}
.nanos-ml *{box-sizing:border-box}.nanos-ml h1,.nanos-ml h2,.nanos-ml h3,.nanos-ml p{margin:0}
.nanos-ml .ml-top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px}
.nanos-ml .ml-path{color:var(--muted);font-size:12px;font-weight:600}.nanos-ml .ml-path b{color:#dde3e9}
.nanos-ml .ml-tag{display:inline-flex;align-items:center;gap:7px;background:#1a1c12;border:1px solid #3a4226;color:#e6f5b8;border-radius:100px;padding:6px 12px;font-size:10px;font-weight:800;letter-spacing:.08em}
.nanos-ml .ml-tag i{width:6px;height:6px;background:var(--accent);border-radius:50%}
.nanos-ml .ml-hero{display:flex;justify-content:space-between;align-items:center;gap:20px;padding:26px 28px;border-radius:16px;background:linear-gradient(115deg,#1a201e,#111419);border:1px solid #2e353a;margin-bottom:18px}
.nanos-ml .ml-hero h1{font-size:clamp(22px,3vw,34px);font-weight:800;letter-spacing:-.04em;line-height:1.15}
.nanos-ml .ml-hero h1 span{color:var(--accent)}
.nanos-ml .ml-hero p{color:#a3adb6;font-size:13px;margin-top:8px;max-width:520px;line-height:1.6}
.nanos-ml .ml-hero svg{flex:none;color:var(--accent);opacity:.9}
.nanos-ml .ml-card{background:var(--surface);border:1px solid var(--border);border-radius:14px;padding:20px}
.nanos-ml .ml-card-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:16px;flex-wrap:wrap}
.nanos-ml .ml-card h2{font-size:15px;font-weight:700;letter-spacing:-.02em}
.nanos-ml .ml-sub{font-size:12px;color:var(--muted);margin-top:3px;line-height:1.5}
.nanos-ml .ml-pill{display:inline-flex;align-items:center;gap:6px;background:#1c2128;border:1px solid #2f363f;color:#c5ccd4;padding:5px 10px;border-radius:100px;font-size:11px;font-weight:600}
.nanos-ml .ml-alert{display:flex;gap:12px;background:#1b1810;border:1px solid #46402a;border-radius:12px;padding:14px 16px;margin-bottom:16px;font-size:12px;color:#d8ccaa;line-height:1.6}
.nanos-ml .ml-alert strong{color:#f2e3b8;display:block;margin-bottom:2px}
.nanos-ml .ml-error{background:#2a151a;border:1px solid #773340;border-radius:12px;color:#ffb5be;padding:14px 16px;margin-bottom:16px;font-size:13px}
.nanos-ml .ml-field{display:block;font-size:11px;font-weight:700;color:#c7ced6;margin-bottom:8px}
.nanos-ml .ml-select,.nanos-ml .ml-input{width:100%;height:44px;background:#0a0c0f;color:#eef0f2;border:1px solid #333941;border-radius:10px;padding:0 13px;font-size:13px;outline:none;transition:.15s}
.nanos-ml .ml-select:focus,.nanos-ml .ml-input:focus{border-color:#b4d956;box-shadow:0 0 0 3px #d6ff641a}
.nanos-ml .ml-select option{background:#121418}
.nanos-ml .ml-periods{display:flex;gap:5px;background:#0b0d10;border:1px solid #333941;border-radius:10px;padding:4px;width:max-content;max-width:100%}
.nanos-ml .ml-periods input{position:absolute;opacity:0;width:1px;height:1px}
.nanos-ml .ml-periods label{display:block;padding:8px 13px;margin:0;border-radius:7px;font-size:12px;font-weight:700;color:var(--muted);cursor:pointer;white-space:nowrap}
.nanos-ml .ml-periods input:checked+label{background:var(--accent);color:#171b0d}
.nanos-ml .ml-primary{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--accent);color:#12150b;border:0;border-radius:10px;min-height:44px;padding:10px 16px;font-size:13px;font-weight:800;cursor:pointer;width:100%;transition:.15s}
.nanos-ml .ml-primary:hover{background:#e3ff9b;transform:translateY(-1px)}
.nanos-ml .ml-primary:disabled{opacity:.4;cursor:not-allowed;transform:none}
.nanos-ml .ml-secondary{display:inline-flex;align-items:center;gap:6px;border:1px solid #333941;background:#171a20;color:#dde3e9;border-radius:8px;padding:8px 11px;font-size:11px;font-weight:600;cursor:pointer;transition:.15s}
.nanos-ml .ml-secondary:hover,.nanos-ml .ml-secondary.active{background:#2a3126;border-color:#b4d956;color:var(--accent)}
.nanos-ml .ml-note{color:var(--muted);font-size:11px;margin-top:6px}
.nanos-ml .ml-kpi{min-height:130px}
.nanos-ml .ml-kpi-label{font-size:11px;color:#9ba4ae;font-weight:600}
.nanos-ml .ml-kpi-value{font-size:clamp(24px,2.5vw,32px);font-weight:800;letter-spacing:-.05em;line-height:1.2;margin-top:14px}
.nanos-ml .ml-kpi-desc{font-size:11px;color:var(--muted);margin-top:5px}
.nanos-ml .ml-chart-wrap{height:300px;position:relative}
.nanos-ml .ml-chart-wrap.sm{height:240px}
.nanos-ml .ml-insight{padding:12px 0;border-bottom:1px solid #232830}
.nanos-ml .ml-insight:first-of-type{padding-top:0}
.nanos-ml .ml-insight:last-child{border-bottom:0;padding-bottom:0}
.nanos-ml .ml-insight-label{color:var(--muted);font-size:11px;margin-bottom:4px}
.nanos-ml .ml-insight-value{font-size:17px;font-weight:700;letter-spacing:-.02em}
.nanos-ml .ml-insight-note{font-size:11px;color:#8b95a1;margin-top:3px}
.nanos-ml .ml-metric{background:#161a20;border:1px solid #262c34;border-radius:10px;padding:14px}
.nanos-ml .ml-metric-label{color:var(--muted);font-size:11px}
.nanos-ml .ml-metric-value{font-size:22px;font-weight:800;letter-spacing:-.03em;margin-top:7px}
.nanos-ml .ml-metric-note{color:var(--muted);font-size:11px;margin-top:4px}
.nanos-ml .ml-range{width:100%;accent-color:var(--accent);cursor:pointer}
.nanos-ml .ml-badge{display:inline-flex;border-radius:7px;padding:5px 9px;background:#232830;color:#d5dbe2;font-size:11px;font-weight:700;margin-top:7px}
.nanos-ml .ml-badge.good{color:#c9f5b3;background:#223322}
.nanos-ml .ml-badge.warn{color:#ffdbad;background:#3a2a1d}
.nanos-ml .ml-badge.bad{color:#ffb3bc;background:#3c2228}
.nanos-ml .ml-week-row{display:grid;grid-template-columns:90px minmax(0,1fr) 50px;gap:10px;align-items:center;margin:13px 0;font-size:12px;color:#c7ced6}
.nanos-ml .ml-track{height:6px;background:#2a3037;border-radius:10px;overflow:hidden}
.nanos-ml .ml-fill{height:100%;display:block;border-radius:10px;background:#8b9b7d}
.nanos-ml .ml-fill.best{background:var(--accent)}
.nanos-ml .ml-table-wrap{overflow:auto;border:1px solid #282e36;border-radius:11px}
.nanos-ml .ml-table{border-collapse:collapse;width:100%;min-width:720px}
.nanos-ml .ml-table th{background:#181c22;color:#949ea9;text-transform:uppercase;letter-spacing:.07em;font-size:10px;font-weight:800;padding:13px 15px;text-align:left;white-space:nowrap}
.nanos-ml .ml-table td{padding:12px 15px;border-top:1px solid #242a31;font-size:12px;color:#d8dee4}
.nanos-ml .ml-table tbody tr:hover{background:#191d23}
.nanos-ml .ml-table tfoot td{background:#1a1e24;font-weight:800;color:#f2f5f7}
.nanos-ml .ml-daytag{display:inline-flex;padding:4px 8px;background:#21262d;border-radius:6px;color:#c7ced6;font-size:11px}
.nanos-ml .ml-daytag.weekend{background:#3a2d20;color:#ffcf95}
.nanos-ml .ml-bar{height:5px;background:#2a3037;border-radius:8px;min-width:70px;overflow:hidden}
.nanos-ml .ml-bar span{display:block;height:100%;background:var(--accent);border-radius:8px}
.nanos-ml .ml-empty{display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:50px 20px}
.nanos-ml .ml-empty-icon{width:58px;height:58px;display:grid;place-items:center;border-radius:16px;background:#1f251b;color:var(--accent);margin-bottom:16px}
.nanos-ml .ml-empty h2{font-size:18px;margin-bottom:6px}
.nanos-ml .ml-empty p{font-size:13px;color:var(--muted);max-width:400px;line-height:1.6}
.nanos-ml .ml-steps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
.nanos-ml .ml-step{background:#161a20;border:1px solid #262c34;border-radius:10px;padding:15px}
.nanos-ml .ml-step-num{font-size:10px;color:var(--accent);letter-spacing:.07em;font-weight:800;margin-bottom:8px}
.nanos-ml .ml-step strong{display:block;font-size:12px;margin-bottom:4px}
.nanos-ml .ml-step p{font-size:11px;color:var(--muted);line-height:1.5}
.nanos-ml .ml-footnote{font-size:11px;color:#838b95;line-height:1.6;margin-top:11px}
@media(max-width:768px){.nanos-ml{border-radius:14px;padding:14px}.nanos-ml .ml-hero{padding:20px}.nanos-ml .ml-hero svg{display:none}.nanos-ml .ml-card{padding:16px}.nanos-ml .ml-chart-wrap{height:240px}.nanos-ml .ml-steps{grid-template-columns:1fr}.nanos-ml .ml-week-row{grid-template-columns:76px minmax(0,1fr) 46px}}
@media print{.nanos-ml{background:#fff;color:#111;border:0}.nanos-ml .ml-no-print{display:none!important}.nanos-ml .ml-card,.nanos-ml .ml-hero{break-inside:avoid}}
</style>

<div class="nanos-ml">
    <div class="ml-top">
        <div class="ml-path">Administración <span style="color:#58616a;margin:0 6px">/</span> <b>Inteligencia de ventas</b></div>
        <div class="ml-tag"><i></i> SIMULACIÓN</div>
    </div>

    <header class="ml-hero">
        <div>
            <h1>Predicción de ventas<br><span>con inteligencia artificial.</span></h1>
            <p>Analiza tendencias por producto y explora escenarios de reposición con datos simulados.</p>
        </div>
        <svg width="52" height="52" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 35 17 23l9 8 16-19"/><path d="M32 12h10v10"/><path d="M5 43h38"/></svg>
    </header>

    <div class="ml-alert">
        <div><strong>Datos simulados</strong>Los resultados provienen de <code style="color:#e7efb4">ml_ventas_simuladas</code>. No usar para decisiones de compra reales.</div>
    </div>

    <?php if(session('error')): ?><div class="ml-error"><?php echo e(session('error')); ?></div><?php endif; ?>
    <?php if($error): ?><div class="ml-error"><strong>Error al generar la predicción.</strong> <?php echo e($error); ?><div style="margin-top:4px;opacity:.8">Verifica que FastAPI esté en el puerto 8001.</div></div><?php endif; ?>

    <section class="ml-card ml-no-print" style="margin-bottom:16px">
        <div class="ml-card-head"><div><h2>Configurar análisis</h2><p class="ml-sub">Producto y horizonte de proyección.</p></div><span class="ml-pill"><?php echo e($modelo); ?></span></div>
        <form method="GET" action="<?php echo e(route('admin.machine-learning.index')); ?>">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-5"><label class="ml-field" for="producto_id">Producto</label><select class="ml-select" name="producto_id" id="producto_id" required><option value="">Seleccionar producto...</option><?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($producto->id); ?>" <?php echo e((string)$productoId === (string)$producto->id ? 'selected' : ''); ?>><?php echo e($producto->nombre); ?> · #<?php echo e($producto->id); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><div class="ml-note"><?php echo e($productos->count()); ?> disponibles</div></div>
                <div class="col-12 col-lg-4"><span class="ml-field" id="horizonte-label">Horizonte</span><div class="ml-periods" role="radiogroup" aria-labelledby="horizonte-label"><?php $__currentLoopData = [7,15,30]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opcion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><input type="radio" name="dias" id="mlDias<?php echo e($opcion); ?>" value="<?php echo e($opcion); ?>" <?php echo e($dias === $opcion ? 'checked' : ''); ?>><label for="mlDias<?php echo e($opcion); ?>"><?php echo e($opcion); ?>d</label></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><div class="ml-note">Proyección diaria</div></div>
                <div class="col-12 col-lg-3"><button type="submit" class="ml-primary" <?php echo e($productos->isEmpty() ? 'disabled' : ''); ?>>↗ Generar análisis</button></div>
            </div>
        </form>
    </section>

    <?php if($hayDatos): ?>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2" style="margin-bottom:12px"><div><span class="ml-sub" style="text-transform:uppercase;letter-spacing:.06em;font-size:10px">Análisis activo</span><div style="font-size:17px;font-weight:800;letter-spacing:-.02em;margin-top:2px"><?php echo e($productoSeleccionado->nombre ?? ($resultado['producto'] ?? 'Producto')); ?> <span style="font-size:12px;color:var(--muted);font-weight:500">· <?php echo e($dias); ?> días</span></div></div></div>

        <div class="row g-3" style="margin-bottom:16px">
            <div class="col-6 col-xl-3"><div class="ml-card ml-kpi"><div class="ml-kpi-label">Demanda total</div><div class="ml-kpi-value" style="color:var(--accent)"><?php echo e(number_format($total, 1)); ?></div><div class="ml-kpi-desc">Próximos <?php echo e($dias); ?> días</div></div></div>
            <div class="col-6 col-xl-3"><div class="ml-card ml-kpi"><div class="ml-kpi-label">Promedio diario</div><div class="ml-kpi-value"><?php echo e(number_format($promedio, 1)); ?></div><div class="ml-kpi-desc">Unidades / día</div></div></div>
            <div class="col-6 col-xl-3"><div class="ml-card ml-kpi"><div class="ml-kpi-label">Pico</div><div class="ml-kpi-value" style="color:var(--cyan)"><?php echo e(number_format($mayor['cantidad'], 1)); ?></div><div class="ml-kpi-desc"><?php echo e($mayor['dia']); ?> · <?php echo e($mayor['corta']); ?></div></div></div>
            <div class="col-6 col-xl-3"><div class="ml-card ml-kpi"><div class="ml-kpi-label">Valle</div><div class="ml-kpi-value"><?php echo e(number_format($menor['cantidad'], 1)); ?></div><div class="ml-kpi-desc"><?php echo e($menor['dia']); ?> · <?php echo e($menor['corta']); ?></div></div></div>
        </div>

        <div class="row g-3" style="margin-bottom:16px">
            <div class="col-12 col-xl-8"><section class="ml-card"><div class="ml-card-head"><div><h2>Proyección</h2><p class="ml-sub" id="mlChartHint">Predicción diaria con banda experimental.</p></div><div class="ml-tabs ml-no-print d-flex gap-1"><button type="button" class="ml-secondary active" data-ml-chart="line">Líneas</button><button type="button" class="ml-secondary" data-ml-chart="bar">Barras</button><button type="button" class="ml-secondary" data-ml-chart="acum">Acumulado</button></div></div><div class="ml-chart-wrap"><canvas id="nanosMlChart" role="img" aria-label="Proyección de ventas simuladas"></canvas></div></section></div>
            <div class="col-12 col-xl-4"><section class="ml-card"><div class="ml-card-head"><div><h2>Resumen</h2></div></div><div class="ml-insight"><div class="ml-insight-label">Producto</div><div class="ml-insight-value"><?php echo e($productoSeleccionado->nombre ?? ($resultado['producto'] ?? 'Producto')); ?></div></div><div class="ml-insight"><div class="ml-insight-label">Pico estimado</div><div class="ml-insight-value"><?php echo e($mayor['dia']); ?></div><div class="ml-insight-note"><?php echo e(number_format($mayor['cantidad'], 2)); ?> u · <?php echo e($mayor['fecha']); ?></div></div><div class="ml-insight"><div class="ml-insight-label">Entrenamiento</div><div class="ml-insight-value"><?php echo e($resultado['dias_entrenamiento'] ?? 'N/D'); ?> días</div><div class="ml-insight-note">ml_ventas_simuladas</div></div><div class="ml-insight"><div class="ml-insight-label">Horizonte</div><div class="ml-insight-value"><?php echo e($dias); ?> días</div></div></section></div>
        </div>

        <div class="row g-3" style="margin-bottom:16px">
            <div class="col-12 col-xl-4"><section class="ml-card"><div class="ml-card-head"><div><h2>Calidad del modelo</h2></div></div><div class="row g-3"><div class="col-6 col-xl-12"><div class="ml-metric"><div class="ml-metric-label">MAE</div><div class="ml-metric-value"><?php echo e(isset($evaluacion['mae']) ? number_format($evaluacion['mae'], 2) : 'N/D'); ?></div><div class="ml-metric-note">Error promedio</div></div></div><div class="col-6 col-xl-12"><div class="ml-metric"><div class="ml-metric-label">WAPE</div><div class="ml-metric-value"><?php echo e(isset($evaluacion['wape_porcentaje']) ? number_format($evaluacion['wape_porcentaje'], 2).'%' : 'N/D'); ?></div><div class="ml-metric-note"><?php echo e($evaluacion['dias_prueba'] ?? 0); ?> días validación</div></div></div></div></section></div>
            <div class="col-12 col-xl-8"><section class="ml-card"><div class="ml-card-head"><div><h2>Observado vs. predicho</h2><p class="ml-sub">Validación temporal.</p></div><span class="ml-pill"><?php echo e(count($comparacion)); ?></span></div><?php if(count($comparacion)): ?><div class="ml-chart-wrap sm"><canvas id="nanosMlValidation" role="img" aria-label="Comparación observado y predicho"></canvas></div><?php else: ?><div class="ml-empty" style="padding:30px 10px"><p>Sin datos de validación.</p></div><?php endif; ?></section></div>
        </div>

        <div class="row g-3" style="margin-bottom:16px">
            <div class="col-12 col-xl-7"><section class="ml-card"><div class="ml-card-head"><div><h2>Simulador de reposición</h2><p class="ml-sub">Prueba escenarios de stock.</p></div><span class="ml-pill">Experimental</span></div><div class="row g-3 mb-3"><div class="col-12 col-md-6"><label for="mlStock" class="ml-field">Stock disponible</label><input id="mlStock" class="ml-input" type="number" min="0" step="0.01" placeholder="Ej. 120"><div class="ml-note">No se lee stock real.</div></div><div class="col-12 col-md-6"><label for="mlMargin" class="ml-field">Margen · <span id="mlMarginText">15</span>%</label><input id="mlMargin" class="ml-range" type="range" min="0" max="50" step="5" value="15"></div></div><div class="row g-3"><div class="col-12 col-sm-6"><div class="ml-metric h-100"><div class="ml-metric-label">Compra sugerida</div><div class="ml-metric-value" style="color:var(--accent)" id="mlBuy">—</div><div class="ml-metric-note" id="mlTarget">Ingresa tu stock.</div></div></div><div class="col-12 col-sm-6"><div class="ml-metric h-100"><div class="ml-metric-label">Cobertura</div><div class="ml-metric-value" id="mlCoverage">—</div><span class="ml-badge" id="mlStockStatus">Sin stock</span></div></div></div></section></div>
            <div class="col-12 col-xl-5"><section class="ml-card"><div class="ml-card-head"><div><h2>Patrón semanal</h2></div></div><?php $topDia = $patron ? array_search(max($patron), $patron) : null; ?> <?php $__currentLoopData = $ordenDias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nombre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(isset($patron[$nombre])): ?><div class="ml-week-row"><span><?php echo e($nombre); ?></span><div class="ml-track"><span class="ml-fill <?php echo e($nombre === $topDia ? 'best' : ''); ?>" style="width:<?php echo e(round($patron[$nombre] / $maxPatron * 100)); ?>%"></span></div><strong style="text-align:right;color:#e8edf2"><?php echo e(number_format($patron[$nombre], 1)); ?></strong></div><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></section></div>
        </div>

        <section class="ml-card" style="margin-bottom:16px"><div class="ml-card-head"><div><h2>Detalle de predicciones</h2><p class="ml-sub">Desglose diario.</p></div><div class="d-flex flex-wrap gap-2 ml-no-print"><button type="button" class="ml-secondary" id="mlExport">↓ CSV</button><button type="button" class="ml-secondary" id="mlPrint">Imprimir</button></div></div><div class="ml-table-wrap"><table class="ml-table"><thead><tr><th>#</th><th>Fecha</th><th>Día</th><th>Predicción</th><th>Mín</th><th>Máx</th><th>Acum.</th><th>Demanda</th></tr></thead><tbody><?php $__currentLoopData = $filas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php $acumulado += $fila['cantidad']; ?><tr><td style="color:#8b95a1"><?php echo e(str_pad($i + 1, 2, '0', STR_PAD_LEFT)); ?></td><td><?php echo e($fila['fecha']); ?></td><td><span class="ml-daytag <?php echo e($fila['finde'] ? 'weekend' : ''); ?>"><?php echo e($fila['dia']); ?></span></td><td><strong style="color:var(--accent)"><?php echo e(number_format($fila['cantidad'], 2)); ?></strong></td><td><?php echo e($fila['minimo'] !== null ? number_format($fila['minimo'], 2) : '—'); ?></td><td><?php echo e($fila['maximo'] !== null ? number_format($fila['maximo'], 2) : '—'); ?></td><td><?php echo e(number_format($acumulado, 2)); ?></td><td><div class="ml-bar"><span style="width:<?php echo e(round($fila['cantidad'] / $maximo * 100)); ?>%"></span></div></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody><tfoot><tr><td colspan="3">TOTAL</td><td><?php echo e(number_format($total, 2)); ?></td><td colspan="4"></td></tr></tfoot></table></div><p class="ml-footnote">Banda ±<?php echo e(isset($intervalo['margen']) ? number_format($intervalo['margen'], 2) : 'N/D'); ?> u según errores de validación. No es intervalo de confianza formal.</p></section>
    <?php elseif(!$error): ?>
        <section class="ml-card"><div class="ml-empty"><div class="ml-empty-icon"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 15 4-5 4 3 5-7"/></svg></div><h2>Comienza tu análisis</h2><p>Elige un producto y un período de 7, 15 o 30 días para ver su demanda simulada.</p></div></section>
    <?php endif; ?>

    <section class="ml-card"><div class="ml-card-head"><div><h2>Cómo funciona</h2></div></div><div class="ml-steps"><div class="ml-step"><div class="ml-step-num">01 / DATOS</div><strong>Historial por producto</strong><p>Python consulta los registros simulados en PostgreSQL.</p></div><div class="ml-step"><div class="ml-step-num">02 / MODELO</div><strong>Random Forest</strong><p>Entrenamiento con separación cronológica.</p></div><div class="ml-step"><div class="ml-step-num">03 / RESULTADOS</div><strong>Predicción y escenarios</strong><p>FastAPI devuelve predicciones, métricas y límites.</p></div></div></section>
</div>

<?php if($hayDatos): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filas = <?php echo json_encode($filas, 15, 512) ?>;
    const comparacion = <?php echo json_encode($comparacion, 15, 512) ?>;
    const productoId = <?php echo json_encode($productoId, 15, 512) ?>;
    const dias = <?php echo json_encode($dias, 15, 512) ?>;
    const cantidades = filas.map(f => Number(f.cantidad));
    const etiquetas = filas.map(f => f.corta);
    const acumulados = [];
    let suma = 0;
    cantidades.forEach(v => { suma += v; acumulados.push(suma); });
    const total = suma;
    const promedio = cantidades.length ? total / cantidades.length : 0;
    const stockInput = document.getElementById('mlStock');
    const marginInput = document.getElementById('mlMargin');
    const canvas = document.getElementById('nanosMlChart');
    const fmt = n => new Intl.NumberFormat('es-BO', { maximumFractionDigits: 2 }).format(n);
    let chart = null;
    let mode = 'line';

    function getStock() {
        if (!stockInput || stockInput.value.trim() === '') return null;
        const n = Number(stockInput.value);
        return Number.isFinite(n) && n >= 0 ? n : null;
    }

    function renderChart() {
        if (!canvas || typeof Chart === 'undefined') return;
        if (chart) chart.destroy();
        const isBar = mode === 'bar';
        const isCumulative = mode === 'acum';
        const datasets = [];
        const hasBand = filas.every(f => f.minimo !== null && f.maximo !== null);
        if (mode === 'line' && hasBand) {
            datasets.push({ label: 'Mín', data: filas.map(f => f.minimo), borderColor: 'rgba(111,216,228,.3)', backgroundColor: 'transparent', borderWidth: 1, pointRadius: 0, tension: .3, fill: false });
            datasets.push({ label: 'Máx', data: filas.map(f => f.maximo), borderColor: 'rgba(111,216,228,.3)', backgroundColor: 'rgba(111,216,228,.12)', borderWidth: 1, pointRadius: 0, tension: .3, fill: '-1' });
        }
        datasets.push({ label: isCumulative ? 'Acumulado' : 'Demanda', data: isCumulative ? acumulados : cantidades, type: isBar ? 'bar' : 'line', borderColor: '#d6ff64', backgroundColor: isBar ? filas.map(f => f.finde ? '#ffb877' : '#d6ff64') : 'rgba(214,255,100,.1)', borderWidth: isBar ? 0 : 2.5, borderRadius: isBar ? 6 : 0, pointRadius: isBar ? 0 : 3, pointHoverRadius: 5, pointBackgroundColor: '#d6ff64', tension: .34, fill: false });
        if (isCumulative && getStock() !== null) datasets.push({ type: 'line', label: 'Stock', data: filas.map(() => getStock()), borderColor: '#6fd8e4', borderWidth: 2, borderDash: [5, 5], pointRadius: 0, fill: false });
        if (!isCumulative) datasets.push({ type: 'line', label: 'Promedio', data: filas.map(() => promedio), borderColor: '#87919e', borderWidth: 1.4, borderDash: [5, 5], pointRadius: 0, fill: false });
        chart = new Chart(canvas, { type: isBar ? 'bar' : 'line', data: { labels: etiquetas, datasets }, options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'bottom', labels: { color: '#aab2bd', boxWidth: 9, usePointStyle: true, padding: 15, font: { size: 11 } } }, tooltip: { backgroundColor: '#1a1e23', borderColor: '#3b424a', borderWidth: 1, padding: 11 } }, scales: { x: { grid: { display: false }, border: { display: false }, ticks: { color: '#8d97a3', maxTicksLimit: 10, maxRotation: 0 } }, y: { beginAtZero: true, border: { display: false }, grid: { color: 'rgba(255,255,255,.05)' }, ticks: { color: '#8d97a3' } } } } });
        document.getElementById('mlChartHint').textContent = isCumulative ? 'Acumulado vs. stock.' : isBar ? 'Distribución diaria.' : 'Predicción diaria con banda.';
    }

    function updatePlanning() {
        const stock = getStock();
        const margin = Number(marginInput.value) / 100;
        document.getElementById('mlMarginText').textContent = marginInput.value;
        const target = Math.ceil(total * (1 + margin));
        document.getElementById('mlTarget').textContent = `Objetivo: ${fmt(target)} u (margen ${marginInput.value}%).`;
        const buy = document.getElementById('mlBuy');
        const coverage = document.getElementById('mlCoverage');
        const status = document.getElementById('mlStockStatus');
        if (stock === null) {
            buy.textContent = '—'; coverage.textContent = '—'; status.textContent = 'Sin stock'; status.className = 'ml-badge';
        } else {
            buy.textContent = `${fmt(Math.max(0, Math.ceil(target - stock)))} u`;
            let used = 0, exhausted = -1;
            for (let i = 0; i < cantidades.length; i++) { used += cantidades[i]; if (used >= stock && cantidades[i] > 0) { exhausted = i; break; } }
            if (stock === 0) { coverage.textContent = '0d'; status.textContent = 'Sin stock'; status.className = 'ml-badge bad'; }
            else if (exhausted === -1) { coverage.textContent = `${dias}+d`; status.textContent = 'Cubre período'; status.className = 'ml-badge good'; }
            else { coverage.textContent = `${exhausted + 1}d`; status.textContent = `Agota: ${filas[exhausted].fecha}`; status.className = 'ml-badge warn'; }
        }
        if (mode === 'acum') renderChart();
    }

    document.querySelectorAll('[data-ml-chart]').forEach(btn => btn.addEventListener('click', function () {
        document.querySelectorAll('[data-ml-chart]').forEach(b => b.classList.remove('active'));
        this.classList.add('active'); mode = this.dataset.mlChart; renderChart();
    }));
    stockInput?.addEventListener('input', updatePlanning);
    marginInput?.addEventListener('input', updatePlanning);
    document.getElementById('mlPrint')?.addEventListener('click', () => window.print());
    document.getElementById('mlExport')?.addEventListener('click', () => {
        const records = [['Fecha','Dia','Prediccion','Minimo','Maximo','Acumulado']];
        filas.forEach((f, i) => records.push([f.fecha, f.dia, f.cantidad, f.minimo ?? '', f.maximo ?? '', acumulados[i]]));
        const csv = '\uFEFF' + records.map(r => r.join(';')).join('\r\n');
        const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
        const a = document.createElement('a'); a.href = url; a.download = `ml_${productoId}_${dias}d.csv`; document.body.appendChild(a); a.click(); a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    });
    if (comparacion.length && typeof Chart !== 'undefined') {
        const vc = document.getElementById('nanosMlValidation');
        if (vc) new Chart(vc, { type: 'line', data: { labels: comparacion.map(f => f.fecha), datasets: [{ label: 'Observado', data: comparacion.map(f => f.real), borderColor: '#6fd8e4', backgroundColor: '#6fd8e4', borderWidth: 2, pointRadius: 2, tension: .25 }, { label: 'Predicho', data: comparacion.map(f => f.predicho), borderColor: '#d6ff64', backgroundColor: '#d6ff64', borderWidth: 2, pointRadius: 2, tension: .25 }] }, options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'bottom', labels: { color: '#aab2bd', usePointStyle: true, boxWidth: 8 } } }, scales: { x: { grid: { display: false }, ticks: { color: '#8d97a3', maxTicksLimit: 8, maxRotation: 0 } }, y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,.05)' }, ticks: { color: '#8d97a3' } } } } });
    }
    renderChart(); updatePlanning();
});
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/admin/machine-learning/index.blade.php ENDPATH**/ ?>