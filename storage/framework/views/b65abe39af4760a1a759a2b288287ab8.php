
<?php $__env->startSection('title', 'Dashboard | Minisúper NANOS'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $user = auth()->user();
    $name = trim((string) ($user?->empleado?->nombres ?? $user?->username ?? 'Administrador'));
    $money = fn($v) => $v === null ? 'Sin datos' : 'Bs '.number_format((float)$v, 2, ',', '.');
    $num   = fn($v) => $v === null ? '—' : number_format((int)$v, 0, ',', '.');

    // Variación hoy vs ayer (sobre la serie de 7 días)
    $delta = function ($series) {
        if (!$series || count($series) < 2) return null;
        $t = $series[count($series)-1]['value']; $y = $series[count($series)-2]['value'];
        if ($y == 0) return $t > 0 ? 100.0 : null;
        return round((($t - $y) / $y) * 100, 1);
    };
    $dSales = $delta($sales['series']);
    $dBuys  = $delta($purchases['series']);

    $kpis = [
        ['label'=>'Ventas de hoy','value'=>$money($sales['today']),'note'=>'vs. ayer','icon'=>'trend','color'=>'red','delta'=>$dSales,'spark'=>$sales['series']],
        ['label'=>'Ventas del mes','value'=>$money($sales['month']),'note'=>'Facturación mensual','icon'=>'bars','color'=>'red','spark'=>null],
        ['label'=>'Inversión del mes','value'=>$money($purchases['month']),'note'=>'Compras de mercadería','icon'=>'down','color'=>'gold','spark'=>null],
        ['label'=>'Ganancia bruta estimada','value'=>$money($grossProfit),'note'=>'Ventas − costo de lo vendido','icon'=>'gem','color'=>'green','spark'=>null],
        ['label'=>'Flujo comercial del mes','value'=>$money($cashDifference),'note'=>'Ventas − compras (no es ganancia)','icon'=>'swap','color'=>'blue','spark'=>null],
        ['label'=>'Compras de hoy','value'=>$money($purchases['today']),'note'=>'vs. ayer','icon'=>'cart','color'=>'gold','delta'=>$dBuys,'spark'=>$purchases['series']],
        ['label'=>'Transacciones de hoy','value'=>$num($sales['count_today']),'note'=>'Ventas registradas','icon'=>'hash','color'=>'blue','spark'=>null],
        ['label'=>'Alertas pendientes','value'=>$num($stats['alertas']),'note'=>'Requieren atención','icon'=>'bell','color'=>'red','spark'=>null],
    ];

    $admin = [
        ['label'=>'Productos','value'=>$stats['productos'],'icon'=>'cube'],
        ['label'=>'Empleados','value'=>$stats['empleados'],'icon'=>'user'],
        ['label'=>'Proveedores','value'=>$stats['proveedores'],'icon'=>'truck'],
        ['label'=>'Almacenes','value'=>$stats['almacenes'],'icon'=>'home'],
        ['label'=>'Usuarios','value'=>$stats['usuarios'],'icon'=>'users'],
        ['label'=>'Compras del mes','value'=>$purchases['count_month'],'icon'=>'cart'],
    ];

    // Íconos SVG (stroke)
    $ico = [
        'trend'=>'<path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/>',
        'bars'=>'<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
        'down'=>'<path d="M12 4v14M6 12l6 6 6-6"/>',
        'gem'=>'<path d="M6 3h12l4 6-10 12L2 9z"/><path d="M2 9h20M9 3l3 6 3-6M12 21L9 9M12 21l3-12"/>',
        'swap'=>'<path d="M7 7h13M16 3l4 4-4 4M17 17H4M8 13l-4 4 4 4"/>',
        'cart'=>'<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a1 1 0 001 .8h9.6a1 1 0 001-.8L21 7H6"/>',
        'hash'=>'<path d="M5 9h14M5 15h14M10 3L8 21M16 3l-2 18"/>',
        'bell'=>'<path d="M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 01-3.4 0"/>',
        'cube'=>'<path d="M21 8L12 3 3 8v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
        'user'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
        'users'=>'<circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5M16 4.5a3.5 3.5 0 010 7M22 20c0-2.6-1.7-4.3-4-5"/>',
        'truck'=>'<path d="M1 6h13v11H1zM14 10h4l4 4v3h-8"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>',
        'home'=>'<path d="M3 11l9-8 9 8v10H3z"/><path d="M9 21v-7h6v7"/>',
        'boxes'=>'<path d="M3 9l9-5 9 5-9 5z"/><path d="M3 9v6l9 5 9-5V9"/>',
        'wallet'=>'<path d="M3 7a2 2 0 012-2h13v4"/><path d="M3 7v11a2 2 0 002 2h15V9H5a2 2 0 01-2-2z"/><circle cx="16.5" cy="14.5" r="1"/>',
        'chart'=>'<path d="M3 3v18h18"/><path d="M7 15l4-5 3 3 5-7"/>',
        'settings'=>'<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 00.3 1.8l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.8-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1a1.7 1.7 0 00-1.1-1.5 1.7 1.7 0 00-1.8.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.8 1.7 1.7 0 00-1.5-1H3a2 2 0 110-4h.1a1.7 1.7 0 001.5-1.1 1.7 1.7 0 00-.3-1.8l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.8.3H9a1.7 1.7 0 001-1.5V3a2 2 0 114 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.8-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.8V9a1.7 1.7 0 001.5 1H21a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1z"/>',
        'package'=>'<path d="M21 8L12 3 3 8v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
        'warehouse'=>'<path d="M3 21V9l9-6 9 6v12"/><path d="M7 21v-8h10v8M7 17h10"/>',
    ];
    $svg = fn($k,$s=20) => '<svg width="'.$s.'" height="'.$s.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'.($ico[$k] ?? $ico['settings']).'</svg>';

    $hasWeek  = $sales['series'] !== null || $purchases['series'] !== null;
    $hasMonth = ($monthly['ventas'] ?? null) !== null || ($monthly['compras'] ?? null) !== null;
    $hasDonut = $sales['month'] !== null && $purchases['month'] !== null && ($sales['month'] + $purchases['month']) > 0;

    $hour = (int) now()->format('H');
    $greet = $hour < 12 ? 'Buenos días' : ($hour < 19 ? 'Buenas tardes' : 'Buenas noches');
?>

<style>
.nanos-v3{--bg:#0a0b0f;--panel:rgba(255,255,255,.035);--panel-solid:#14151c;--line:rgba(255,255,255,.08);--line2:rgba(255,255,255,.14);--txt:#f5f5f8;--muted:#8d90a0;--red:#f04353;--gold:#f0b95b;--green:#4fd1a5;--blue:#6b9cff;color:var(--txt);max-width:1640px;margin:0 auto;padding:6px 0 50px;font-family:'Inter',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;position:relative}
.nanos-v3 *{box-sizing:border-box}.nanos-v3 a{text-decoration:none}
.nanos-v3 svg{display:block}
@keyframes nvUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@keyframes nvPulse{0%,100%{box-shadow:0 0 0 0 rgba(240,67,83,.55)}50%{box-shadow:0 0 0 7px rgba(240,67,83,0)}}
.nv-in{animation:nvUp .55s cubic-bezier(.2,.7,.2,1) both}

/* Hero */
.nv-hero{position:relative;overflow:hidden;border-radius:26px;padding:30px 34px;margin-bottom:26px;border:1px solid rgba(240,67,83,.28);background:
 radial-gradient(600px 260px at 92% -10%,rgba(240,67,83,.35),transparent 65%),
 radial-gradient(420px 220px at 0% 120%,rgba(240,185,91,.14),transparent 65%),
 linear-gradient(135deg,#1d1016,#12131a 60%)}
.nv-hero:after{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);background-size:38px 38px;mask-image:radial-gradient(circle at 85% 20%,#000,transparent 65%);-webkit-mask-image:radial-gradient(circle at 85% 20%,#000,transparent 65%);pointer-events:none}
.nv-hero-in{position:relative;z-index:1;display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap}
.nv-kicker{display:inline-flex;align-items:center;gap:9px;color:#ff8d98;font-size:11px;letter-spacing:2.4px;font-weight:800;text-transform:uppercase}
.nv-kicker i{width:8px;height:8px;border-radius:50%;background:var(--red);animation:nvPulse 2s infinite}
.nv-hero h1{font-size:clamp(26px,3.4vw,40px);font-weight:850;letter-spacing:-1.4px;margin:10px 0 8px;line-height:1.1}
.nv-hero h1 span{background:linear-gradient(90deg,#ff7b87,#f0b95b);-webkit-background-clip:text;background-clip:text;color:transparent}
.nv-sub{color:#b9b5bc;font-size:13.5px;margin:0;max-width:560px;line-height:1.6}
.nv-hero-side{display:flex;flex-direction:column;align-items:flex-end;gap:10px}
.nv-date{display:inline-flex;align-items:center;gap:9px;border:1px solid var(--line2);background:rgba(10,11,15,.55);backdrop-filter:blur(8px);padding:11px 16px;border-radius:13px;font-size:12.5px;color:#e6e6ec;font-weight:600}
.nv-chip{display:inline-flex;align-items:center;gap:8px;border-radius:30px;border:1px solid rgba(240,67,83,.4);background:rgba(240,67,83,.12);color:#ffb3bb;padding:8px 14px;font-size:11px;font-weight:700}

/* Section head */
.nv-head{display:flex;align-items:end;justify-content:space-between;gap:10px;margin:30px 0 14px}
.nv-head h2{font-size:16px;font-weight:800;margin:0;letter-spacing:-.2px;display:flex;align-items:center;gap:10px}
.nv-head h2:before{content:'';width:4px;height:16px;border-radius:4px;background:linear-gradient(var(--red),var(--gold))}
.nv-head span{font-size:11px;color:var(--muted)}

/* KPIs */
.nv-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.nv-kpi{--c:var(--red);position:relative;overflow:hidden;background:var(--panel);border:1px solid var(--line);border-radius:20px;padding:20px 20px 18px;backdrop-filter:blur(6px);transition:transform .25s,border-color .25s,box-shadow .25s;min-width:0}
.nv-kpi.gold{--c:var(--gold)}.nv-kpi.green{--c:var(--green)}.nv-kpi.blue{--c:var(--blue)}
.nv-kpi:before{content:'';position:absolute;right:-40px;top:-40px;width:130px;height:130px;border-radius:50%;background:radial-gradient(circle,var(--c),transparent 70%);opacity:.14;transition:opacity .25s}
.nv-kpi:hover{transform:translateY(-4px);border-color:var(--line2);box-shadow:0 18px 40px -20px var(--c)}
.nv-kpi:hover:before{opacity:.28}
.nv-kpi-top{display:flex;align-items:center;justify-content:space-between;gap:10px;position:relative}
.nv-kpi-label{font-size:12px;color:#b6b9c6;font-weight:600}
.nv-kpi-icon{display:grid;place-items:center;width:40px;height:40px;border-radius:13px;color:var(--c);background:color-mix(in srgb,var(--c) 14%,transparent);border:1px solid color-mix(in srgb,var(--c) 28%,transparent);flex-shrink:0}
.nv-kpi-value{font-size:clamp(20px,2vw,29px);font-weight:850;letter-spacing:-.9px;margin:16px 0 10px;overflow-wrap:anywhere;position:relative}
.nv-kpi-foot{display:flex;align-items:center;justify-content:space-between;gap:8px;min-height:22px;position:relative}
.nv-kpi-note{font-size:11px;color:var(--muted)}
.nv-delta{display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:800;padding:3px 8px;border-radius:20px}
.nv-delta.up{color:#5fe0b4;background:rgba(79,209,165,.13)}.nv-delta.down{color:#ff7d89;background:rgba(240,67,83,.14)}.nv-delta.flat{color:var(--muted);background:rgba(255,255,255,.06)}
.nv-spark{position:absolute;left:0;right:0;bottom:0;height:46px;opacity:.9;pointer-events:none}
.nv-kpi.has-spark{padding-bottom:50px}

/* Panels */
.nv-warning{display:flex;gap:12px;align-items:flex-start;border:1px solid rgba(240,185,91,.3);background:rgba(240,185,91,.07);border-radius:14px;padding:14px 18px;color:#ecd09b;font-size:12.5px;line-height:1.6;margin-top:16px}
.nv-warning svg{flex:none;margin-top:2px}
.nv-warning code{background:rgba(255,255,255,.08);padding:1px 6px;border-radius:5px;font-size:11.5px}
.nv-two{display:grid;grid-template-columns:minmax(0,1.7fr) minmax(300px,1fr);gap:14px;margin-top:14px}
.nv-panel{background:var(--panel);border:1px solid var(--line);border-radius:20px;padding:22px 22px 20px;min-width:0;backdrop-filter:blur(6px)}
.nv-panel-top{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:18px;flex-wrap:wrap}
.nv-panel-top h3{margin:0;font-size:15px;font-weight:800}
.nv-panel-top p{margin:5px 0 0;font-size:11.5px;color:var(--muted)}
.nv-action{font-size:11.5px;color:#ff8b96;font-weight:750;padding:7px 12px;border-radius:10px;border:1px solid rgba(240,67,83,.25);background:rgba(240,67,83,.07);transition:.2s}
.nv-action:hover{background:rgba(240,67,83,.16)}
.nv-tabs{display:inline-flex;background:rgba(255,255,255,.05);border:1px solid var(--line);border-radius:11px;padding:3px}
.nv-tabs button{border:0;background:transparent;color:var(--muted);font:inherit;font-size:11.5px;font-weight:700;padding:6px 13px;border-radius:8px;cursor:pointer;transition:.2s}
.nv-tabs button.on{background:linear-gradient(135deg,#f04353,#c92d3d);color:#fff;box-shadow:0 6px 16px -6px #f04353}
.nv-chart{height:290px;position:relative}
.nv-chart.sm{height:230px}
.nv-chart-empty{display:grid;place-items:center;min-height:240px;padding:24px;border:1px dashed var(--line2);border-radius:14px;color:#a9abb8;text-align:center;font-size:13px;line-height:1.8}
.nv-legend{display:flex;flex-wrap:wrap;gap:16px;margin-top:14px;color:#b3b5c0;font-size:11.5px}
.nv-legend b{display:inline-block;width:10px;height:10px;border-radius:4px;margin-right:7px;vertical-align:-1px}
.nv-summary{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;padding-top:16px;border-top:1px solid var(--line)}
.nv-summary div{flex:1;min-width:120px}
.nv-summary small{display:block;font-size:10.5px;color:var(--muted);margin-bottom:4px}
.nv-summary strong{font-size:14.5px;font-weight:800}

/* Donut */
.nv-donut-wrap{position:relative;height:210px}
.nv-donut-center{position:absolute;inset:0;display:grid;place-content:center;text-align:center;pointer-events:none}
.nv-donut-center small{font-size:10.5px;color:var(--muted)}
.nv-donut-center strong{font-size:22px;font-weight:850;letter-spacing:-.6px}
.nv-donut-list{margin-top:14px;display:grid;gap:9px}
.nv-donut-list div{display:flex;justify-content:space-between;align-items:center;font-size:12px;color:#c6c8d3}
.nv-donut-list b{display:inline-block;width:9px;height:9px;border-radius:3px;margin-right:8px}
.nv-donut-list strong{font-weight:800;color:var(--txt)}

/* Alerts */
.nv-alert{display:flex;gap:12px;padding:13px 0;border-bottom:1px solid var(--line)}
.nv-alert:last-child{border-bottom:0;padding-bottom:0}.nv-alert:first-child{padding-top:0}
.nv-alert-icon{width:35px;height:35px;flex:none;display:grid;place-items:center;background:rgba(240,67,83,.12);border:1px solid rgba(240,67,83,.25);border-radius:11px;color:#ff7885}
.nv-alert strong{display:block;font-size:12.5px}
.nv-alert p{color:#a3a6b2;font-size:11.5px;line-height:1.55;margin:4px 0}
.nv-alert time{color:#7b808d;font-size:10.5px}
.nv-empty{padding:40px 12px;text-align:center;color:#a0a3af;font-size:12.5px;line-height:1.7}
.nv-empty svg{margin:0 auto 10px;opacity:.5}

/* Mini stats */
.nv-admin{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:12px}
.nv-mini{background:var(--panel);border:1px solid var(--line);border-radius:16px;padding:16px 17px;min-width:0;display:flex;align-items:center;gap:13px;transition:.25s}
.nv-mini:hover{border-color:var(--line2);transform:translateY(-2px)}
.nv-mini-icon{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;color:#ff7a87;background:rgba(240,67,83,.1);flex:none}
.nv-mini strong{display:block;font-size:21px;font-weight:850;line-height:1;overflow-wrap:anywhere}
.nv-mini span{color:var(--muted);font-size:11px;display:block;margin-top:5px}

/* Shortcuts */
.nv-shortcuts{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
.nv-shortcut{position:relative;display:flex;align-items:center;gap:13px;padding:16px;background:var(--panel);border:1px solid var(--line);border-radius:16px;color:var(--txt)!important;transition:.25s;overflow:hidden}
.nv-shortcut:hover{transform:translateY(-3px);border-color:rgba(240,67,83,.5);background:rgba(240,67,83,.06)}
.nv-short-icon{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:linear-gradient(135deg,rgba(240,67,83,.2),rgba(240,185,91,.12));color:#ff8c97;flex:none;transition:.25s}
.nv-shortcut:hover .nv-short-icon{background:linear-gradient(135deg,#f04353,#c92d3d);color:#fff}
.nv-shortcut strong{display:block;font-size:12.5px}
.nv-shortcut small{display:block;color:var(--muted);font-size:10.5px;margin-top:4px}
.nv-shortcut .nv-arrow{margin-left:auto;color:var(--muted);opacity:0;transform:translateX(-6px);transition:.25s}
.nv-shortcut:hover .nv-arrow{opacity:1;transform:none;color:#ff8c97}
.nv-note{font-size:11px;line-height:1.8;color:#8b8e9b;margin-top:22px;padding:14px 18px;border:1px solid var(--line);border-radius:14px;background:rgba(255,255,255,.02)}

@media(max-width:1250px){.nv-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.nv-admin{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:900px){.nv-two{grid-template-columns:1fr}.nv-shortcuts{grid-template-columns:repeat(2,minmax(0,1fr))}.nv-hero-side{align-items:flex-start}}
@media(max-width:560px){.nv-grid{gap:10px}.nv-kpi{padding:15px}.nv-kpi-value{font-size:20px}.nv-hero{padding:22px}.nv-admin{grid-template-columns:repeat(2,minmax(0,1fr))}.nv-shortcuts{grid-template-columns:1fr}.nv-panel{padding:16px}}
</style>

<div class="nanos-v3">
    
    <header class="nv-hero nv-in">
        <div class="nv-hero-in">
            <div>
                <div class="nv-kicker"><i></i>NANOS / Centro de control</div>
                <h1><?php echo e($greet); ?>, <span><?php echo e($name ?: 'Administrador'); ?></span></h1>
                <p class="nv-sub">Supervisa ventas, inversión, rentabilidad e inventario de tu minisúper desde un solo lugar.</p>
            </div>
            <div class="nv-hero-side">
                <div class="nv-date"><?php echo $svg('chart',16); ?> <?php echo e(now()->translatedFormat('l, d \d\e F \d\e Y')); ?></div>
                <span class="nv-chip">Panel administrativo · Valores en Bs</span>
            </div>
        </div>
    </header>

    
    <div class="nv-head"><h2>Resumen financiero y operativo</h2><span>Datos en tiempo real</span></div>
    <div class="nv-grid">
        <?php $__currentLoopData = $kpis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $kpi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $hasSpark = !empty($kpi['spark']); $d = $kpi['delta'] ?? null; ?>
            <article class="nv-kpi <?php echo e($kpi['color']); ?> <?php echo e($hasSpark ? 'has-spark' : ''); ?> nv-in" style="animation-delay:<?php echo e($i*55); ?>ms">
                <div class="nv-kpi-top"><span class="nv-kpi-label"><?php echo e($kpi['label']); ?></span><span class="nv-kpi-icon"><?php echo $svg($kpi['icon'],20); ?></span></div>
                <div class="nv-kpi-value"><?php echo e($kpi['value']); ?></div>
                <div class="nv-kpi-foot">
                    <span class="nv-kpi-note"><?php echo e($kpi['note']); ?></span>
                    <?php if(array_key_exists('delta',$kpi)): ?>
                        <?php if($d === null): ?><span class="nv-delta flat">— sin datos</span>
                        <?php else: ?><span class="nv-delta <?php echo e($d > 0 ? 'up' : ($d < 0 ? 'down' : 'flat')); ?>"><?php echo e($d > 0 ? '▲' : ($d < 0 ? '▼' : '●')); ?> <?php echo e(abs($d)); ?>%</span><?php endif; ?>
                    <?php endif; ?>
                </div>
                <?php if($hasSpark): ?><canvas class="nv-spark" data-spark='<?php echo json_encode(array_column($kpi['spark'], 'value'), 512) ?>' data-color="<?php echo e($kpi['color']); ?>"></canvas><?php endif; ?>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php if($grossProfit === null): ?>
        <div class="nv-warning nv-in"><?php echo $svg('bell',18); ?><div><strong>Ganancia pendiente de cálculo.</strong> Para obtener una ganancia bruta confiable se requiere el costo unitario histórico de cada producto vendido en <code>detalle_ventas</code>. No se muestra una ganancia inventada.</div></div>
    <?php endif; ?>

    
    <div class="nv-two">
        <section class="nv-panel nv-in">
            <div class="nv-panel-top">
                <div><h3>Ventas vs. inversión</h3><p id="nvChartSub">Comparación diaria de los últimos 7 días</p></div>
                <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                    <?php if($hasWeek && $hasMonth): ?>
                        <div class="nv-tabs" id="nvTabs"><button class="on" data-mode="week">7 días</button><button data-mode="month">6 meses</button></div>
                    <?php endif; ?>
                    <?php if(\Illuminate\Support\Facades\Route::has('admin.reportes.index')): ?><a class="nv-action" href="<?php echo e(route('admin.reportes.index')); ?>">Ver reportes →</a><?php endif; ?>
                </div>
            </div>
            <?php if($hasWeek || $hasMonth): ?>
                <div class="nv-chart"><canvas id="nanosFinancialChart" role="img" aria-label="Gráfico de ventas e inversión"></canvas></div>
                <div class="nv-legend"><span><b style="background:#f04353"></b>Ventas</span><span><b style="background:#f0b95b"></b>Compras / inversión</span></div>
            <?php else: ?>
                <div class="nv-chart-empty">No se encontraron columnas de importes y fechas compatibles en ventas o compras.</div>
            <?php endif; ?>
        </section>

        <section class="nv-panel nv-in" style="animation-delay:80ms">
            <div class="nv-panel-top"><div><h3>Distribución del mes</h3><p>Ventas frente a inversión</p></div></div>
            <?php if($hasDonut): ?>
                <?php
                    $totalMes = $sales['month'] + $purchases['month'];
                    $pctV = round($sales['month'] / $totalMes * 100);
                ?>
                <div class="nv-donut-wrap"><canvas id="nanosDonut"></canvas><div class="nv-donut-center"><small>Ventas</small><strong><?php echo e($pctV); ?>%</strong></div></div>
                <div class="nv-donut-list">
                    <div><span><b style="background:#f04353"></b>Ventas</span><strong><?php echo e($money($sales['month'])); ?></strong></div>
                    <div><span><b style="background:#f0b95b"></b>Inversión</span><strong><?php echo e($money($purchases['month'])); ?></strong></div>
                    <?php if($grossProfit !== null): ?><div><span><b style="background:#4fd1a5"></b>Ganancia bruta</span><strong><?php echo e($money($grossProfit)); ?></strong></div><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="nv-empty"><?php echo $svg('chart',34); ?>Aún no hay ventas y compras del mes para comparar.</div>
            <?php endif; ?>
        </section>
    </div>

    <div class="nv-two">
        <section class="nv-panel nv-in">
            <div class="nv-panel-top"><div><h3>Productos más vendidos</h3><p>Top 5 del mes por unidades</p></div></div>
            <?php if($topProducts): ?>
                <div class="nv-chart sm"><canvas id="nanosTop"></canvas></div>
            <?php else: ?>
                <div class="nv-empty"><?php echo $svg('cube',34); ?>Sin ventas detalladas este mes o faltan columnas compatibles en <code>detalle_ventas</code>.</div>
            <?php endif; ?>
        </section>

        <section class="nv-panel nv-in" style="animation-delay:80ms">
            <div class="nv-panel-top"><div><h3>Alertas recientes</h3><p>Eventos que requieren seguimiento</p></div><?php if(\Illuminate\Support\Facades\Route::has('admin.alertas.index')): ?><a class="nv-action" href="<?php echo e(route('admin.alertas.index')); ?>">Revisar →</a><?php endif; ?></div>
            <?php $__empty_1 = true; $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="nv-alert"><span class="nv-alert-icon"><?php echo $svg('bell',17); ?></span><div><strong><?php echo e($alert['title']); ?></strong><p><?php echo e($alert['description']); ?></p><time><?php echo e($alert['date']); ?></time></div></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="nv-empty"><?php echo $svg('bell',34); ?>No hay alertas recientes disponibles.</div>
            <?php endif; ?>
        </section>
    </div>

    
    <div class="nv-head"><h2>Indicadores del negocio</h2><span>Registros actuales</span></div>
    <div class="nv-admin">
        <?php $__currentLoopData = $admin; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="nv-mini"><div class="nv-mini-icon"><?php echo $svg($item['icon'],20); ?></div><div><strong><?php echo e($num($item['value'])); ?></strong><span><?php echo e($item['label']); ?></span></div></article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="nv-head"><h2>Accesos rápidos</h2><span>Módulos habilitados</span></div>
    <div class="nv-shortcuts">
        <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a class="nv-shortcut" href="<?php echo e(route($link['route'])); ?>">
                <span class="nv-short-icon"><?php echo $svg($link['icon'],21); ?></span>
                <span><strong><?php echo e($link['name']); ?></strong><small><?php echo e($link['desc']); ?></small></span>
                <span class="nv-arrow"><?php echo $svg('swap',0); ?>→</span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <p class="nv-note">Inversión: suma de compras de mercadería registradas en el período, no incluye gastos operativos. Ganancia bruta: ventas menos costo histórico de productos vendidos, antes de alquiler, sueldos, impuestos y otros gastos. Flujo comercial: ventas menos compras del período; no equivale a utilidad ni a saldo real de caja. «Sin datos» significa que no se pudo calcular el indicador con las columnas detectadas.</p>
</div>

<?php
    $hasAnyChart = $hasWeek || $hasMonth || $hasDonut || $topProducts || $sales['series'] || $purchases['series'];
?>
<?php if($hasAnyChart): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    const C = {red:'#f04353', gold:'#f0b95b', green:'#4fd1a5', blue:'#6b9cff', muted:'#8d90a0', grid:'rgba(255,255,255,.06)'};
    const bs = v => 'Bs ' + Number(v).toLocaleString('es-BO',{minimumFractionDigits:2,maximumFractionDigits:2});
    const grad = (ctx, color, h = 280) => {
        const g = ctx.createLinearGradient(0, 0, 0, h);
        g.addColorStop(0, color + '55'); g.addColorStop(1, color + '00');
        return g;
    };
    Chart.defaults.font.family = "'Inter',system-ui,sans-serif";
    Chart.defaults.color = C.muted;

    /* ---------- Sparklines en KPIs ---------- */
    document.querySelectorAll('canvas.nv-spark').forEach(cv => {
        const data = JSON.parse(cv.dataset.spark || '[]');
        const col = {red:C.red, gold:C.gold, green:C.green, blue:C.blue}[cv.dataset.color] || C.red;
        const ctx = cv.getContext('2d');
        new Chart(cv, {
            type:'line',
            data:{labels:data.map((_,i)=>i),datasets:[{data,borderColor:col,backgroundColor:grad(ctx,col,46),fill:true,tension:.4,borderWidth:2,pointRadius:0}]},
            options:{responsive:true,maintainAspectRatio:false,animation:{duration:900},plugins:{legend:{display:false},tooltip:{enabled:false}},scales:{x:{display:false},y:{display:false,beginAtZero:true}},layout:{padding:{top:6}}}
        });
    });

    /* ---------- Gráfico principal (7 días / 6 meses) ---------- */
    const mainCv = document.getElementById('nanosFinancialChart');
    if (mainCv) {
        const sets = {
            week:  {ventas:<?php echo json_encode($sales['series'], 15, 512) ?>,  compras:<?php echo json_encode($purchases['series'], 15, 512) ?>,  sub:'Comparación diaria de los últimos 7 días'},
            month: {ventas:<?php echo json_encode($monthly['ventas'], 15, 512) ?>, compras:<?php echo json_encode($monthly['compras'], 15, 512) ?>, sub:'Comparación mensual de los últimos 6 meses'}
        };
        const ctx = mainCv.getContext('2d');
        const build = (m) => {
            const s = sets[m];
            const base = s.ventas || s.compras || [];
            const vals = x => x ? x.map(p => p.value) : base.map(() => null);
            return {
                labels: base.map(p => p.label),
                datasets: [
                    {label:'Ventas (Bs)',data:vals(s.ventas),borderColor:C.red,backgroundColor:grad(ctx,C.red,290),fill:true,tension:.38,borderWidth:3,pointRadius:4,pointHoverRadius:7,pointBackgroundColor:'#0a0b0f',pointBorderColor:C.red,pointBorderWidth:2},
                    {label:'Inversión (Bs)',data:vals(s.compras),borderColor:C.gold,backgroundColor:grad(ctx,C.gold,290),fill:true,tension:.38,borderWidth:2.5,pointRadius:4,pointHoverRadius:7,pointBackgroundColor:'#0a0b0f',pointBorderColor:C.gold,pointBorderWidth:2}
                ]
            };
        };
        const start = sets.week.ventas || sets.week.compras ? 'week' : 'month';
        const chart = new Chart(mainCv, {
            type:'line', data: build(start),
            options:{
                responsive:true,maintainAspectRatio:false,interaction:{intersect:false,mode:'index'},
                animation:{duration:800,easing:'easeOutQuart'},
                plugins:{legend:{display:false},tooltip:{backgroundColor:'#14151c',borderColor:'rgba(255,255,255,.14)',borderWidth:1,padding:12,titleColor:'#fff',bodyColor:'#d6d8e2',cornerRadius:12,callbacks:{label:c=>c.dataset.label.replace(' (Bs)','')+': '+bs(c.parsed.y)}}},
                scales:{x:{ticks:{color:C.muted},grid:{display:false},border:{display:false}},y:{beginAtZero:true,ticks:{color:C.muted,callback:v=>Number(v).toLocaleString('es-BO')},grid:{color:C.grid},border:{display:false}}}
            }
        });
        const sub = document.getElementById('nvChartSub');
        if (sub) sub.textContent = sets[start].sub;
        document.querySelectorAll('#nvTabs button').forEach(b => b.addEventListener('click', () => {
            document.querySelectorAll('#nvTabs button').forEach(x => x.classList.remove('on'));
            b.classList.add('on');
            chart.data = build(b.dataset.mode);
            chart.update();
            if (sub) sub.textContent = sets[b.dataset.mode].sub;
        }));
    }

    /* ---------- Donut ---------- */
    const dn = document.getElementById('nanosDonut');
    if (dn) {
        new Chart(dn, {
            type:'doughnut',
            data:{labels:['Ventas','Inversión'],datasets:[{data:[<?php echo e((float)($sales['month'] ?? 0)); ?>,<?php echo e((float)($purchases['month'] ?? 0)); ?>],backgroundColor:[C.red,C.gold],borderColor:'#12131a',borderWidth:4,hoverOffset:8,borderRadius:8}]},
            options:{responsive:true,maintainAspectRatio:false,cutout:'74%',animation:{animateRotate:true,duration:1000},plugins:{legend:{display:false},tooltip:{backgroundColor:'#14151c',borderColor:'rgba(255,255,255,.14)',borderWidth:1,padding:11,cornerRadius:12,callbacks:{label:c=>' '+c.label+': '+bs(c.parsed)}}}}
        });
    }

    /* ---------- Top productos ---------- */
    const tp = document.getElementById('nanosTop');
    if (tp) {
        const top = <?php echo json_encode($topProducts ?? [], 15, 512) ?>;
        const ctx = tp.getContext('2d');
        const g = ctx.createLinearGradient(0,0,400,0);
        g.addColorStop(0,'#c92d3d'); g.addColorStop(1,'#ff7a87');
        new Chart(tp, {
            type:'bar',
            data:{labels:top.map(p=>p.label.length>26?p.label.slice(0,25)+'…':p.label),datasets:[{label:'Unidades',data:top.map(p=>p.value),backgroundColor:g,borderRadius:8,borderSkipped:false,barThickness:20}]},
            options:{indexAxis:'y',responsive:true,maintainAspectRatio:false,animation:{duration:900},plugins:{legend:{display:false},tooltip:{backgroundColor:'#14151c',borderColor:'rgba(255,255,255,.14)',borderWidth:1,padding:11,cornerRadius:12,callbacks:{label:c=>' '+Number(c.parsed.x).toLocaleString('es-BO')+' unidades'}}},scales:{x:{beginAtZero:true,grid:{color:C.grid},border:{display:false},ticks:{color:C.muted,precision:0}},y:{grid:{display:false},border:{display:false},ticks:{color:'#d6d8e2',font:{weight:600}}}}}
        });
    }
});
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>