
<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('breadcrumb', 'Dashboard'); ?>
<?php

    $usuario = auth()->user();

    $nombre  = $usuario->nombre ?? $usuario->username ?? 'Personal de pesaje';

    $resumen = $resumen ?? [];

    $metricas = [

        ['titulo'=>'Pesajes de hoy',      'valor'=>data_get($resumen,'hoy'),       'icono'=>'scale',    'hint'=>'Registros del día'],

        ['titulo'=>'Pesajes del mes',     'valor'=>data_get($resumen,'mes'),       'icono'=>'calendar', 'hint'=>'Acumulado mensual'],

        ['titulo'=>'Etiquetas generadas', 'valor'=>data_get($resumen,'etiquetas'), 'icono'=>'barcode',  'hint'=>'Listas para caja'],

        ['titulo'=>'Total registrado',    'valor'=>data_get($resumen,'total'),     'icono'=>'layers',   'hint'=>'Importe acumulado'],

    ];

    $iconos = [

        'scale'    => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v3"/><path d="M5 21h14"/><path d="M6 7h12l3 8a6 6 0 0 1-12 0L6 7Z"/><path d="M9 7 7 11"/></svg>',

        'calendar' => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>',

        'barcode'  => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5v14M8 5v14M12 5v14M16 5v14M20 5v14"/></svg>',

        'layers'   => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 13 9 5 9-5"/><path d="m3 18 9 5 9-5"/></svg>',

    ];

?>

<?php $__env->startPush('styles'); ?>
<style>

:root{

  --red:#e11d2e;--red-hi:#ff2d3f;--red-dark:#8f0a16;--red-soft:rgba(225,29,46,.10);

  --ink:#0b0c0e;--ink-1:#111216;--ink-2:#171921;--ink-3:#1e2029;--ink-4:#2a2d38;

  --line:#2a2d38;--line-2:#23262f;

  --text:#eceef2;--text-2:#b7bac4;--text-3:#7d818d;--text-4:#5a5e6a;

  --bg:#0a0b0d;

  --radius:16px;--radius-sm:12px;--radius-xs:9px;

  --shadow-md:0 10px 30px rgba(0,0,0,.45);

  --shadow-red:0 8px 24px rgba(225,29,46,.35);

  --font:'Inter',system-ui,-apple-system,'Segoe UI',Roboto,Arial,sans-serif;

  --mono:'JetBrains Mono','SF Mono',ui-monospace,Consolas,monospace;

}
/* ============ HEADING ============ */

.heading{display:flex;justify-content:space-between;align-items:flex-start;gap:20px;margin:30px 0 24px}

.eyebrow{font-size:11px;font-weight:800;letter-spacing:1.6px;color:#ff8b96;text-transform:uppercase}

.heading h1{

  font-size:28px;letter-spacing:-.8px;margin:8px 0 6px;font-weight:750;

  background:linear-gradient(180deg,#fff 0%,#b7bac4 100%);

  -webkit-background-clip:text;background-clip:text;color:transparent;

}

.heading p{color:var(--text-3);margin:0;font-size:13.5px;max-width:560px}

.btn{

  display:inline-flex;align-items:center;justify-content:center;gap:9px;

  padding:11px 18px;border-radius:10px;font-weight:650;font-size:13.5px;

  transition:transform .08s,background .15s,box-shadow .15s;border:1px solid transparent;

}

.btn:active{transform:translateY(1px)}

.btn-red{

  background:linear-gradient(180deg,var(--red) 0%,var(--red-dark) 100%);

  color:#fff;box-shadow:var(--shadow-red);border-color:rgba(255,255,255,.08);

}

.btn-red:hover{background:linear-gradient(180deg,var(--red-hi) 0%,var(--red) 100%)}

/* ============ STATS ============ */

.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}

.stat{

  background:linear-gradient(180deg,var(--ink-1) 0%,#0d0e12 100%);

  border:1px solid var(--line-2);border-radius:var(--radius);

  padding:20px 22px;position:relative;overflow:hidden;

  box-shadow:var(--shadow-md);transition:border-color .15s;

}

.stat:hover{border-color:var(--ink-4)}

.stat::before{

  content:'';position:absolute;top:0;left:0;right:0;height:1px;

  background:linear-gradient(90deg,transparent,rgba(255,255,255,.08),transparent);

}

.stat-top{display:flex;justify-content:space-between;align-items:center;gap:10px}

.stat-title{font-size:12.5px;color:var(--text-3);font-weight:650;letter-spacing:.1px}

.stat-icon{

  width:40px;height:40px;display:grid;place-items:center;border-radius:11px;

  background:var(--red-soft);color:#ff8b96;border:1px solid rgba(225,29,46,.24);

  flex:none;

}

.stat-value{

  font-size:30px;font-weight:850;letter-spacing:-1px;margin:14px 0 3px;

  color:#fff;font-variant-numeric:tabular-nums;

}

.stat-hint{font-size:11.5px;color:var(--text-4)}

.stat-hint.empty{color:#ff8b96;opacity:.75}

/* ============ ACCIONES RÁPIDAS ============ */

.actions-wrap{

  margin-top:22px;

  background:linear-gradient(180deg,var(--ink-1) 0%,#0d0e12 100%);

  border:1px solid var(--line-2);border-radius:var(--radius);

  overflow:hidden;box-shadow:var(--shadow-md);position:relative;

}

.actions-wrap::before{

  content:'';position:absolute;top:0;left:0;right:0;height:1px;

  background:linear-gradient(90deg,transparent,rgba(255,255,255,.08),transparent);

}

.actions-head{padding:18px 22px;border-bottom:1px solid var(--line-2);background:rgba(255,255,255,.01)}

.actions-head h2{font-size:15px;margin:0;color:#fff;font-weight:700;letter-spacing:-.2px}

.actions-head p{font-size:12px;color:var(--text-3);margin:3px 0 0}

.actions{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;padding:18px}

.action{

  border:1px solid var(--line-2);padding:16px;border-radius:12px;

  display:flex;align-items:center;gap:13px;transition:border-color .15s,background .15s;

  background:rgba(255,255,255,.01);

}

.action:hover{border-color:rgba(225,29,46,.35);background:var(--ink-2)}

.action-symbol{

  width:44px;height:44px;border-radius:11px;display:grid;place-items:center;flex:none;

  background:var(--red-soft);color:#ff8b96;border:1px solid rgba(225,29,46,.24);

}

.action strong{display:block;font-size:13.5px;color:#fff;font-weight:650}

.action small{display:block;color:var(--text-3);font-size:11.5px;margin-top:3px;line-height:1.45}

.action-arrow{margin-left:auto;color:var(--text-4);transition:color .15s,transform .15s}

.action:hover .action-arrow{color:#ff8b96;transform:translateX(2px)}

@media(max-width:1150px){.stats{grid-template-columns:repeat(2,1fr)}.actions{grid-template-columns:1fr}}
@media(max-width:560px){.heading{flex-direction:column}.stats{grid-template-columns:1fr}.heading .btn{width:100%}}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="heading">

      <div>

        <div class="eyebrow">Área de pesaje</div>

        <h1>Bienvenido, <?php echo e($nombre); ?></h1>

        <p>Gestiona los pesajes y las etiquetas de tus productos desde un solo lugar.</p>

      </div>

      <a class="btn btn-red" href="<?php echo e(route('pesaje.create')); ?>">

        <span>＋</span> Registrar nuevo pesaje

      </a>

    </section>

    

    <section class="stats" aria-label="Resumen de pesajes">

      <?php $__currentLoopData = $metricas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <?php ($num = is_numeric($m['valor'])); ?>

        <article class="stat">

          <div class="stat-top">

            <span class="stat-title"><?php echo e($m['titulo']); ?></span>

            <span class="stat-icon"><?php echo $iconos[$m['icono']] ?? ''; ?></span>

          </div>

          <div class="stat-value">

            <?php echo e($num ? ($m['icono'] === 'layers' ? 'Bs '.number_format((float) $m['valor'], 2, ',', '.') : number_format((float) $m['valor'], 0, ',', '.')) : '—'); ?>


          </div>

          <div class="stat-hint <?php echo e($num ? '' : 'empty'); ?>">

            <?php echo e($num ? $m['hint'] : 'Pendiente de conectar datos'); ?>


          </div>

        </article>

      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </section>

    

    <section class="actions-wrap">

      <div class="actions-head">

        <h2>Accesos rápidos</h2>

        <p>Funciones principales del área</p>

      </div>

      <div class="actions">

        <a class="action" href="<?php echo e(route('pesaje.create')); ?>">

          <span class="action-symbol">

            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v3"/><path d="M5 21h14"/><path d="M6 7h12l3 8a6 6 0 0 1-12 0L6 7Z"/></svg>

          </span>

          <span>

            <strong>Registrar pesaje</strong>

            <small>Iniciar un nuevo registro de peso y producto</small>

          </span>

          <span class="action-arrow">→</span>

        </a>

        <a class="action" href="<?php echo e(route('pesaje.index')); ?>">

          <span class="action-symbol">

            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h10"/></svg>

          </span>

          <span>

            <strong>Consultar historial</strong>

            <small>Revisar pesajes y acceder a sus etiquetas</small>

          </span>

          <span class="action-arrow">→</span>

        </a>

      </div>

    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('pesaje.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/pesaje/dashboard.blade.php ENDPATH**/ ?>