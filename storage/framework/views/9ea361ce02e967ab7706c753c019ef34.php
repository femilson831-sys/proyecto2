<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Etiqueta <?php echo e($etiqueta->codigo_barra); ?> · NANOS</title>
<style>
:root{--red:#c9172b;--ink:#0b0b0d;--muted:#555;--line:#222}
*{box-sizing:border-box}
html,body{margin:0}
body{font:12px/1.35 'Helvetica Neue',Arial,sans-serif;background:#e9eaee;color:var(--ink);padding:22px 14px;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.toolbar{max-width:80mm;margin:0 auto 18px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap}
.toolbar a,.toolbar button{border:0;border-radius:8px;padding:11px 18px;font:600 13px 'Helvetica Neue',Arial,sans-serif;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:background .15s,transform .08s}
.toolbar a{background:#1c1d22;color:#fff}.toolbar a:hover{background:#2a2c33}
.toolbar button{background:var(--red);color:#fff;box-shadow:0 6px 18px rgba(201,23,43,.35)}.toolbar button:hover{background:#a91122}
.toolbar button:active{transform:translateY(1px)}
.etiqueta{position:relative;width:80mm;max-width:100%;margin:0 auto;background:#fff;padding:5mm 4mm 4mm;border-radius:4px;box-shadow:0 8px 28px rgba(0,0,0,.14);overflow:hidden;font-family:'Courier New',ui-monospace,monospace;color:var(--ink)}
.etiqueta .watermark{position:absolute;inset:0;display:grid;place-items:center;pointer-events:none;z-index:0}
.etiqueta .watermark img{width:75%;max-width:60mm;height:auto;opacity:.10;filter:grayscale(100%)}
.etiqueta > *:not(.watermark){position:relative;z-index:1}
.brand{text-align:center;font-weight:900;letter-spacing:3px;font-size:20px;line-height:1}
.brand-sub{text-align:center;font-size:9px;letter-spacing:1.6px;color:var(--muted);margin-top:4px;text-transform:uppercase}
.rule{border-top:1.5px dashed var(--line);margin:9px 0}.rule.solid{border-top-style:solid;border-top-width:1px}
.meta-line{display:flex;justify-content:space-between;gap:6px;font-size:10.5px;line-height:1.4}.meta-line b{font-weight:700}
.product-name{font:700 14px/1.25 'Helvetica Neue',Arial,sans-serif;letter-spacing:-.1px;margin:2px 0 4px;word-break:break-word}
.product-line{display:flex;justify-content:space-between;gap:8px;font-size:11.5px;font-variant-numeric:tabular-nums}.product-line span:last-child{font-weight:700}
.total-row{display:flex;justify-content:space-between;align-items:baseline;margin:10px 0 6px}.total-cap{font-size:10.5px;letter-spacing:1.4px;font-weight:700;color:var(--muted)}
.total{font-size:22px;font-weight:900;letter-spacing:-.4px;font-variant-numeric:tabular-nums}
.barcode{margin:12px 0 4px;padding:6px 0;border-top:1.5px solid var(--ink);border-bottom:1.5px solid var(--ink);overflow:hidden}
.barcode svg{display:block;width:100%;height:72px;max-width:100%}
.code{text-align:center;font:700 13px/1 'Courier New',monospace;letter-spacing:1.6px;margin-top:6px}
.notice{font-size:9px;line-height:1.35;color:var(--muted);text-align:center;margin:10px 0 0;letter-spacing:.2px}
/* Modal incorporado al historial: no repetir botones dentro del marco. */
body.embedded{padding:20px 8px}body.embedded .toolbar{display:none}
@media print{
 @page{size:80mm auto;margin:0}
 html,body,body.embedded{background:#fff;padding:0;margin:0}
 .toolbar{display:none!important}
 .etiqueta{width:80mm;max-width:none;margin:0;padding:3mm 3mm 2mm;border-radius:0;box-shadow:none}
 .etiqueta .watermark img{opacity:.09}
 .rule{border-top-color:#000}.barcode svg{height:70px}
}
</style>
</head>
<body class="<?php echo e(request()->boolean('modal') ? 'embedded' : ''); ?>">
<div class="toolbar">
  <a href="<?php echo e(route('pesaje.index')); ?>">← Volver al historial</a>
  <button type="button" onclick="window.print()">🖨 Imprimir etiqueta</button>
</div>
<article class="etiqueta">
  <div class="watermark" aria-hidden="true"><img src="<?php echo e(asset('img/logo.png')); ?>" alt=""></div>
  <div class="brand">NANOS</div>
  <div class="brand-sub">Productos pesados · Pasar por caja</div>
  <div class="rule"></div>
  <div class="meta-line"><span>N.º</span><b><?php echo e($cabecera->numero_pesaje); ?></b></div>
  <div class="meta-line"><span>Fecha</span><b><?php echo e(\Carbon\Carbon::parse($cabecera->fecha)->format('d/m/Y H:i')); ?></b></div>
  <div class="rule"></div>
  <?php ($total = 0); ?>
  <?php $__currentLoopData = $detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php ($total += (float) $detalle->importe); ?>
    <div class="product-name"><?php echo e($detalle->nombre); ?></div>
    <div class="product-line">
      <span><?php echo e(number_format((float)$detalle->peso, 3, ',', '.')); ?> kg × Bs <?php echo e(number_format((float)$detalle->precio_por_unidad, 2, ',', '.')); ?></span>
      <span>Bs <?php echo e(number_format((float)$detalle->importe, 2, ',', '.')); ?></span>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <div class="rule solid"></div>
  <div class="total-row"><span class="total-cap">TOTAL</span><span class="total">Bs <?php echo e(number_format($total, 2, ',', '.')); ?></span></div>
  <div class="barcode"><?php echo $codigoSvg; ?></div>
  <div class="code"><?php echo e($etiqueta->codigo_barra); ?></div>
  <p class="notice">Etiqueta pendiente de cobro. El inventario se descuenta únicamente después de completar la venta en Caja.</p>
</article>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/pesaje/etiqueta.blade.php ENDPATH**/ ?>