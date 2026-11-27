

<?php $__env->startSection('title', 'Historial de pesajes'); ?>
<?php $__env->startSection('breadcrumb', 'Historial de pesajes'); ?>
<?php $__env->startSection('page_title', 'Pesajes registrados'); ?>
<?php $__env->startSection('page_description', 'Consulta los productos pesados, filtra registros y revisa sus etiquetas sin abrir otras pestañas.'); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* Estilos EXCLUSIVOS del historial; el sidebar y encabezado vienen de pesaje.layout */
.hist-actions{display:flex;justify-content:flex-end;margin:-64px 0 28px;position:relative}
.hist-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 17px;min-height:44px;border-radius:10px;border:1px solid #343642;text-decoration:none;font-weight:700;font-size:13px;color:#f5f5f5;background:#22242c;cursor:pointer}
.hist-btn:hover{background:#30323c}
.hist-btn-red{background:linear-gradient(130deg,#e11d2e,#a70d1e);border-color:#ce1b2b;box-shadow:0 9px 22px #d7193122;color:white}
.hist-btn-red:hover{background:#ed273b}
.hist-filter{display:grid;grid-template-columns:minmax(0,1fr) 190px auto auto;gap:12px;padding:17px;margin-bottom:20px;background:#17191f;border:1px solid #30323c;border-radius:14px;align-items:end}
.hist-filter label{display:block;margin:0 0 7px;font-size:11px;color:#a5a7b2}
.hist-filter input{width:100%;height:44px;padding:10px 13px;border-radius:9px;border:1px solid #383b45;background:#101116;color:#fff}
.hist-filter input:focus{outline:2px solid #e11d2e;outline-offset:1px}
.hist-filter .hist-btn{min-height:44px}
.hist-table-card{background:#17191f;border:1px solid #30323c;border-radius:15px;overflow:hidden}
.hist-scroll{overflow-x:auto}
.hist-table{width:100%;border-collapse:collapse;min-width:800px}
.hist-table th{text-align:left;background:#1e2028;padding:15px 17px;font-size:11px;color:#a5a7b2;letter-spacing:.6px;text-transform:uppercase;border:0}
.hist-table td{padding:15px 17px;border-top:1px solid #30323c;vertical-align:middle;color:#d2d4dc;font-size:13px}
.hist-table tr:hover td{background:#20222b}
.hist-strong{color:#f4f4f6;font-weight:750}
.hist-sub{display:block;color:#878995;font-size:11px;margin-top:4px}
.hist-code{color:#ff8491;font:700 12px ui-monospace,Consolas,monospace;letter-spacing:.2px}
.hist-print{display:inline-flex;gap:7px;align-items:center;border:1px solid #8c1a2a;border-radius:9px;background:#35151d;color:#ff9ba5;padding:9px 13px;font-weight:700;white-space:nowrap;font-size:12px;cursor:pointer}
.hist-print:hover{background:#611b2a;color:white}
.hist-muted{color:#8e909a}
.hist-empty{text-align:center;padding:50px 16px;color:#a5a7b2}
.hist-empty h3{color:white;margin:0 0 8px}
.hist-empty p{margin:0 0 20px}
.hist-pagination{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:13px;padding:16px 18px;border-top:1px solid #30323c;color:#a5a7b2;font-size:12px}
.hist-pages{display:flex;gap:5px;flex-wrap:wrap}
.hist-pages a,.hist-pages span{display:inline-flex;align-items:center;justify-content:center;padding:7px 11px;min-width:34px;border:1px solid #343642;background:#202129;border-radius:8px;color:#e9e9ef}
.hist-pages .hist-current{background:#d71931;border-color:#d71931;color:white}
.hist-pages .hist-disabled{opacity:.38}
/* Modal integrado para etiqueta: iframe en mismo origen, nunca target=_blank */
.hist-modal{display:none;position:fixed;inset:0;z-index:1500;align-items:center;justify-content:center;padding:15px;background:#000b;backdrop-filter:blur(5px)}
.hist-modal.open{display:flex}
.hist-dialog{width:min(650px,100%);height:min(780px,95dvh);display:flex;flex-direction:column;background:#15161c;border:1px solid #393b45;border-radius:16px;overflow:hidden;box-shadow:0 25px 90px #0009}
.hist-modal-head,.hist-modal-foot{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:15px 19px;border-bottom:1px solid #343641}
.hist-modal-head h2{margin:0;font-size:16px}
.hist-modal-head small{color:#a5a7b2;font-size:12px}
.hist-modal-foot{border-bottom:0;border-top:1px solid #343641;justify-content:flex-end}
.hist-frame{display:block;flex:1;width:100%;border:0;background:#eee;min-height:0}
body.hist-modal-open{overflow:hidden}
@media(max-width:900px){.hist-filter{grid-template-columns:1fr 1fr}.hist-filter .hist-search{grid-column:1/-1}.hist-actions{margin:0 0 20px;justify-content:flex-start}}
@media(max-width:600px){.hist-filter{grid-template-columns:1fr}.hist-filter .hist-search{grid-column:auto}.hist-actions .hist-btn{width:100%}.hist-modal{padding:5px}.hist-dialog{height:98dvh}.hist-modal-foot .hist-btn{flex:1}.hist-pagination{align-items:flex-start}}
@media print{.hist-modal{display:none!important}}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="hist-actions">
    <a class="hist-btn hist-btn-red" href="<?php echo e(route('pesaje.create')); ?>">＋ Nuevo pesaje</a>
</div>

<form class="hist-filter" method="GET" action="<?php echo e(route('pesaje.index')); ?>" role="search">
    <div class="hist-search">
        <label for="histBuscar">Buscar por producto, número o código</label>
        <input id="histBuscar" type="search" name="q" value="<?php echo e($busqueda ?? ''); ?>" placeholder="Ej. frutilla, PRD-001 o etiqueta">
    </div>
    <div>
        <label for="histFecha">Fecha</label>
        <input id="histFecha" type="date" name="fecha" value="<?php echo e($fecha ?? ''); ?>">
    </div>
    <button type="submit" class="hist-btn hist-btn-red">Filtrar</button>
    <a class="hist-btn" href="<?php echo e(route('pesaje.index')); ?>">Limpiar</a>
</form>

<section class="hist-table-card" aria-label="Historial de pesajes">
    <?php if($pesajes->count() > 0): ?>
        <div class="hist-scroll">
            <table class="hist-table">
                <thead>
                    <tr>
                        <th>N.º</th>
                        <th>Producto</th>
                        <th>Peso</th>
                        <th>Importe</th>
                        <th>Fecha</th>
                        <th>Etiqueta</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__currentLoopData = $pesajes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pesaje): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><span class="hist-strong">#<?php echo e($pesaje->id); ?></span></td>
                        <td>
                            <span class="hist-strong"><?php echo e($pesaje->producto); ?></span>
                            <span class="hist-sub"><?php echo e($pesaje->codigo ?? 'Sin código'); ?></span>
                        </td>
                        <td><?php echo e(number_format((float) $pesaje->peso, 3, ',', '.')); ?> kg</td>
                        <td class="hist-strong">Bs <?php echo e(number_format((float) $pesaje->importe, 2, ',', '.')); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($pesaje->fecha)->format('d/m/Y H:i')); ?></td>
                        <td>
                            <?php if($pesaje->codigo_barra): ?>
                                <span class="hist-code"><?php echo e($pesaje->codigo_barra); ?></span>
                            <?php else: ?>
                                <span class="hist-muted">Sin etiqueta</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($pesaje->codigo_barra): ?>
                                <button type="button"
                                        class="hist-print js-etiqueta"
                                        data-url="<?php echo e(route('pesaje.etiqueta', ['pesaje' => $pesaje->id])); ?>"
                                        data-numero="<?php echo e($pesaje->numero_pesaje ?? $pesaje->id); ?>">
                                    🖨 Ver / imprimir
                                </button>
                            <?php else: ?>
                                <span class="hist-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <div class="hist-pagination">
            <span>Mostrando <?php echo e($pesajes->firstItem()); ?>–<?php echo e($pesajes->lastItem()); ?> de <?php echo e($pesajes->total()); ?> pesajes</span>
            <nav class="hist-pages" aria-label="Páginas del historial">
                <?php if($pesajes->onFirstPage()): ?>
                    <span class="hist-disabled">←</span>
                <?php else: ?>
                    <a href="<?php echo e($pesajes->previousPageUrl()); ?>" aria-label="Página anterior">←</a>
                <?php endif; ?>
                <?php
                    $primera = max(1, $pesajes->currentPage() - 2);
                    $ultima = min($pesajes->lastPage(), $pesajes->currentPage() + 2);
                ?>
                <?php for($pagina = $primera; $pagina <= $ultima; $pagina++): ?>
                    <?php if($pagina === $pesajes->currentPage()): ?>
                        <span class="hist-current" aria-current="page"><?php echo e($pagina); ?></span>
                    <?php else: ?>
                        <a href="<?php echo e($pesajes->url($pagina)); ?>"><?php echo e($pagina); ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if($pesajes->hasMorePages()): ?>
                    <a href="<?php echo e($pesajes->nextPageUrl()); ?>" aria-label="Página siguiente">→</a>
                <?php else: ?>
                    <span class="hist-disabled">→</span>
                <?php endif; ?>
            </nav>
        </div>
    <?php else: ?>
        <div class="hist-empty">
            <h3>No se encontraron pesajes</h3>
            <p>Prueba otros filtros o registra un nuevo pesaje.</p>
            <a href="<?php echo e(route('pesaje.create')); ?>" class="hist-btn hist-btn-red">Crear pesaje</a>
        </div>
    <?php endif; ?>
</section>

<div class="hist-modal" id="modalEtiqueta" aria-hidden="true">
    <div class="hist-dialog" role="dialog" aria-modal="true" aria-labelledby="modalEtiquetaTitulo">
        <div class="hist-modal-head">
            <div>
                <h2 id="modalEtiquetaTitulo">Etiqueta de pesaje</h2>
                <small id="modalEtiquetaNumero">Vista previa</small>
            </div>
            <button class="hist-btn" type="button" id="modalEtiquetaX" aria-label="Cerrar">✕</button>
        </div>
        <iframe class="hist-frame" id="iframeEtiqueta" title="Vista previa de etiqueta" src="about:blank"></iframe>
        <div class="hist-modal-foot">
            <button class="hist-btn" type="button" id="modalEtiquetaCerrar">Cerrar</button>
            <button class="hist-btn hist-btn-red" type="button" id="modalEtiquetaImprimir" disabled>🖨 Imprimir etiqueta</button>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(() => {
    'use strict';
    const modal = document.getElementById('modalEtiqueta');
    const iframe = document.getElementById('iframeEtiqueta');
    const btnImprimir = document.getElementById('modalEtiquetaImprimir');
    const btnCerrar = document.getElementById('modalEtiquetaCerrar');
    const btnX = document.getElementById('modalEtiquetaX');
    const numero = document.getElementById('modalEtiquetaNumero');
    let disparador = null;
    let esperando = false;

    function abrir(boton) {
        disparador = boton;
        numero.textContent = 'Pesaje ' + boton.dataset.numero;
        btnImprimir.disabled = true;
        esperando = true;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('hist-modal-open');
        iframe.src = boton.dataset.url + '?modal=1';
        btnX.focus();
    }
    function cerrar() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('hist-modal-open');
        btnImprimir.disabled = true;
        esperando = false;
        iframe.src = 'about:blank';
        disparador?.focus();
    }
    document.querySelectorAll('.js-etiqueta').forEach(boton => boton.addEventListener('click', () => abrir(boton)));
    iframe.addEventListener('load', () => {
        if (!esperando) return;
        esperando = false;
        try {
            const actual = iframe.contentWindow.location.href;
            const valida = actual.startsWith(window.location.origin + '/');
            btnImprimir.disabled = !valida;
        } catch (_) { btnImprimir.disabled = true; }
    });
    btnImprimir.addEventListener('click', () => {
        if (btnImprimir.disabled) return;
        try { iframe.contentWindow.focus(); iframe.contentWindow.print(); }
        catch (_) { alert('No se pudo abrir el diálogo de impresión.'); }
    });
    [btnCerrar, btnX].forEach(b => b.addEventListener('click', cerrar));
    modal.addEventListener('click', e => { if (e.target === modal) cerrar(); });
    window.addEventListener('keydown', e => { if (e.key === 'Escape' && modal.classList.contains('open')) cerrar(); });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('pesaje.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/pesaje/historial.blade.php ENDPATH**/ ?>