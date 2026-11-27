
<?php $__env->startSection('title', 'Etiqueta de código de barras | NANOS'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $ico = [
        'back'  => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'print' => '<path d="M6 9V3h12v6"/><rect x="3" y="9" width="18" height="9" rx="2"/><path d="M6 14h12v7H6z"/>',
        'dl'    => '<path d="M12 3v12M7 10l5 5 5-5M4 21h16"/>',
        'img'   => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="1.6"/><path d="m21 15-5-5L5 21"/>',
        'copy'  => '<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/>',
        'code'  => '<path d="M4 5v14M8 5v14M12 5v14M15 5v14M19 5v14M21 5v14"/>',
        'tag'   => '<path d="M20 13 11 22 2 13V3h10l8 8a1.5 1.5 0 0 1 0 2Z"/><circle cx="7" cy="8" r="1.5"/>',
        'info'  => '<circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v5h1"/>',
        'alert' => '<path d="M12 3 2 20h20L12 3Z"/><path d="M12 10v4M12 17h.01"/>',
        'grid'  => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
    ];
    $svg = fn($k,$s=18) => '<svg width="'.$s.'" height="'.$s.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($ico[$k] ?? '').'</svg>';
?>

<style>
.nbc{--bg:#0a0b0f;--panel:rgba(255,255,255,.035);--panel2:rgba(255,255,255,.055);--line:rgba(255,255,255,.08);--line2:rgba(255,255,255,.15);--txt:#f5f5f8;--muted:#8d90a0;--red:#f04353;--gold:#f0b95b;--green:#4fd1a5;
  max-width:1180px;margin:0 auto;padding:6px 0 50px;color:var(--txt);font-family:'Inter',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif}
.nbc *{box-sizing:border-box}.nbc a{text-decoration:none}.nbc svg{display:block;flex:none}
@keyframes nbcUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@keyframes nbcPulse{0%,100%{box-shadow:0 0 0 0 rgba(240,67,83,.55)}50%{box-shadow:0 0 0 7px rgba(240,67,83,0)}}
.nbc-in{animation:nbcUp .55s cubic-bezier(.2,.7,.2,1) both}

/* Hero */
.nbc-hero{position:relative;overflow:hidden;border-radius:26px;padding:28px 32px;margin-bottom:22px;border:1px solid rgba(240,67,83,.28);
  background:radial-gradient(560px 240px at 92% -10%,rgba(240,67,83,.34),transparent 65%),radial-gradient(400px 200px at 0% 120%,rgba(240,185,91,.13),transparent 65%),linear-gradient(135deg,#1d1016,#12131a 60%)}
.nbc-hero:after{content:'';position:absolute;inset:0;pointer-events:none;background-image:linear-gradient(rgba(255,255,255,.035) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.035) 1px,transparent 1px);background-size:38px 38px;-webkit-mask-image:radial-gradient(circle at 85% 20%,#000,transparent 65%);mask-image:radial-gradient(circle at 85% 20%,#000,transparent 65%)}
.nbc-hero-in{position:relative;z-index:1;display:flex;justify-content:space-between;align-items:center;gap:18px;flex-wrap:wrap}
.nbc-kicker{display:inline-flex;align-items:center;gap:9px;color:#ff8d98;font-size:11px;letter-spacing:2.4px;font-weight:800;text-transform:uppercase}
.nbc-kicker i{width:8px;height:8px;border-radius:50%;background:var(--red);animation:nbcPulse 2s infinite}
.nbc-hero h1{font-size:clamp(25px,3.2vw,38px);font-weight:850;letter-spacing:-1.3px;margin:10px 0 12px;line-height:1.1}
.nbc-hero h1 span{background:linear-gradient(90deg,#ff7b87,#f0b95b);-webkit-background-clip:text;background-clip:text;color:transparent}
.nbc-chips{display:flex;flex-wrap:wrap;gap:8px}
.nbc-chip{display:inline-flex;align-items:center;gap:8px;max-width:100%;padding:8px 13px;border-radius:30px;font-size:12px;font-weight:700;border:1px solid var(--line2);background:rgba(10,11,15,.55);backdrop-filter:blur(8px);color:#e6e6ec}
.nbc-chip svg{color:#ff7a87}
.nbc-chip.mono{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;letter-spacing:.5px}
.nbc-chip span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}

/* Botones */
.nbc-btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;border:1px solid transparent;border-radius:13px;padding:12px 18px;font:inherit;font-size:13.5px;font-weight:750;color:#fff;cursor:pointer;
  background:linear-gradient(135deg,#f04353,#c92d3d);box-shadow:0 12px 26px -12px rgba(240,67,83,.9);transition:transform .2s,box-shadow .2s,background .2s,border-color .2s}
.nbc-btn:hover{transform:translateY(-2px);box-shadow:0 16px 30px -12px rgba(240,67,83,1)}
.nbc-btn:active{transform:translateY(0)}
.nbc-btn:focus-visible,.nbc-input:focus-visible,.nbc-select:focus-visible{outline:2px solid #ff777d;outline-offset:3px}
.nbc-btn.ghost{background:var(--panel2);border-color:var(--line2);color:#e6e6ec;box-shadow:none}
.nbc-btn.ghost:hover{background:rgba(240,67,83,.1);border-color:rgba(240,67,83,.45);box-shadow:none}
.nbc-btn.lg{padding:14px 22px;font-size:14px}
.nbc-btn.block{width:100%}

/* Layout */
.nbc-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:16px;align-items:start}
.nbc-panel{background:var(--panel);border:1px solid var(--line);border-radius:22px;padding:24px;backdrop-filter:blur(6px);min-width:0}
.nbc-ph{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:20px}
.nbc-ph h2{margin:0;font-size:15.5px;font-weight:800;display:flex;align-items:center;gap:10px}
.nbc-ph h2:before{content:'';width:4px;height:16px;border-radius:4px;background:linear-gradient(var(--red),var(--gold))}
.nbc-ph p{margin:6px 0 0 14px;font-size:11.5px;color:var(--muted)}

/* Formulario */
.nbc-field{margin-bottom:20px}
.nbc-label{display:flex;align-items:center;justify-content:space-between;gap:8px;font-size:12px;font-weight:750;color:#c3c6d3;margin-bottom:9px}
.nbc-label small{font-weight:600;color:var(--muted);font-size:11px}
.nbc-select,.nbc-input{display:block;width:100%;padding:12px 14px;border-radius:13px;border:1px solid var(--line2);background:rgba(255,255,255,.045);color:#fff;font:inherit;font-size:13.5px;transition:border-color .2s,box-shadow .2s,background .2s}
.nbc-select:hover,.nbc-input:hover{border-color:rgba(255,255,255,.26)}
.nbc-select:focus,.nbc-input:focus{outline:none;border-color:var(--red);box-shadow:0 0 0 3px rgba(240,67,83,.2);background:rgba(255,255,255,.07)}
.nbc-select{appearance:none;-webkit-appearance:none;padding-right:38px;background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'><path fill='%23a4a5b0' d='M6 8 0 0h12z'/></svg>");background-repeat:no-repeat;background-position:right 14px center}
.nbc-select option{background:#14151c;color:#fff}

/* Stepper */
.nbc-step{display:flex;align-items:stretch;border:1px solid var(--line2);border-radius:13px;background:rgba(255,255,255,.045);overflow:hidden;transition:border-color .2s,box-shadow .2s}
.nbc-step:focus-within{border-color:var(--red);box-shadow:0 0 0 3px rgba(240,67,83,.2)}
.nbc-step button{width:48px;border:0;background:transparent;color:#d8dae4;font-size:20px;font-weight:700;cursor:pointer;transition:background .2s,color .2s}
.nbc-step button:hover{background:rgba(240,67,83,.16);color:#fff}
.nbc-step input{flex:1;min-width:0;border:0;background:transparent;color:#fff;text-align:center;font:inherit;font-size:18px;font-weight:800;padding:11px 0;-moz-appearance:textfield}
.nbc-step input::-webkit-outer-spin-button,.nbc-step input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0}
.nbc-step input:focus{outline:none}
.nbc-quick{display:flex;gap:7px;margin-top:9px;flex-wrap:wrap}
.nbc-quick button{border:1px solid var(--line);background:rgba(255,255,255,.04);color:#b7bac7;font:inherit;font-size:11.5px;font-weight:700;padding:5px 12px;border-radius:20px;cursor:pointer;transition:.2s}
.nbc-quick button:hover{border-color:rgba(240,67,83,.5);color:#fff;background:rgba(240,67,83,.12)}

/* Segmentado columnas */
.nbc-seg{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.nbc-seg label{position:relative;cursor:pointer}
.nbc-seg input{position:absolute;opacity:0;inset:0;cursor:pointer}
.nbc-seg span{display:flex;flex-direction:column;align-items:center;gap:8px;padding:12px 8px;border:1px solid var(--line);border-radius:13px;background:rgba(255,255,255,.035);color:#aeb1bf;font-size:11.5px;font-weight:700;transition:.2s}
.nbc-seg span i{display:grid;gap:3px;width:34px}
.nbc-seg span i b{display:block;height:9px;border-radius:2px;background:currentColor;opacity:.55}
.nbc-seg label:hover span{border-color:var(--line2);color:#fff}
.nbc-seg input:checked + span{color:#fff;border-color:rgba(240,67,83,.55);background:linear-gradient(135deg,rgba(240,67,83,.22),rgba(240,185,91,.07));box-shadow:0 10px 22px -14px rgba(240,67,83,.9)}
.nbc-seg input:checked + span i b{background:linear-gradient(135deg,#ff7a87,#f0b95b);opacity:1}
.nbc-seg input:focus-visible + span{outline:2px solid #ff777d;outline-offset:2px}

/* Switch */
.nbc-switch{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border:1px solid var(--line);border-radius:13px;background:rgba(255,255,255,.03);cursor:pointer;font-size:12.5px;font-weight:650;color:#d3d5df}
.nbc-switch small{display:block;color:var(--muted);font-weight:500;font-size:11px;margin-top:3px}
.nbc-switch input{position:absolute;opacity:0;pointer-events:none}
.nbc-switch .tg{position:relative;width:42px;height:24px;border-radius:20px;background:rgba(255,255,255,.14);flex:none;transition:background .25s}
.nbc-switch .tg:after{content:'';position:absolute;left:3px;top:3px;width:18px;height:18px;border-radius:50%;background:#fff;transition:transform .25s}
.nbc-switch input:checked + .tg{background:linear-gradient(135deg,#f04353,#c92d3d)}
.nbc-switch input:checked + .tg:after{transform:translateX(18px)}
.nbc-switch input:focus-visible + .tg{outline:2px solid #ff777d;outline-offset:3px}

/* Resumen */
.nbc-summary{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin:22px 0 18px;padding:14px;border:1px solid var(--line);border-radius:16px;background:rgba(255,255,255,.03)}
.nbc-summary div{text-align:center;min-width:0}
.nbc-summary strong{display:block;font-size:20px;font-weight:850;letter-spacing:-.5px}
.nbc-summary small{display:block;margin-top:3px;font-size:10.5px;color:var(--muted)}
.nbc-actions{display:grid;gap:10px}
.nbc-actions .row{display:grid;grid-template-columns:1fr 1fr;gap:10px}

/* Mensajes */
.nbc-note{display:flex;gap:11px;align-items:flex-start;margin:18px 0 0;padding:13px 15px;border-radius:14px;border:1px solid rgba(240,185,91,.28);background:rgba(240,185,91,.06);color:#e9d09c;font-size:12px;line-height:1.65}
.nbc-note svg{margin-top:2px}
.nbc-error{display:flex;gap:11px;align-items:flex-start;margin-top:14px;padding:13px 15px;border-radius:14px;border:1px solid rgba(240,67,83,.35);background:rgba(240,67,83,.1);color:#ff9aa3;font-size:12.5px;line-height:1.6}
.nbc-error[hidden]{display:none}
.nbc-empty{text-align:center;padding:34px 12px;color:#a0a3af;font-size:13px;line-height:1.7}
.nbc-empty svg{margin:0 auto 12px;color:#ff7a87;opacity:.8}

/* Vista previa */
.nbc-stage{position:relative;display:grid;place-items:center;min-height:330px;padding:28px 20px;border-radius:18px;border:1px solid var(--line);overflow:hidden;
  background:radial-gradient(circle at 50% 0%,rgba(240,67,83,.12),transparent 60%),repeating-linear-gradient(45deg,#13141b,#13141b 12px,#15161e 12px,#15161e 24px)}
.nbc-paper{position:relative;width:100%;max-width:370px;background:#fff;color:#111;padding:18px 16px 14px;text-align:center;border-radius:6px;overflow:hidden;
  box-shadow:0 26px 50px -18px rgba(0,0,0,.8),0 0 0 1px rgba(255,255,255,.06);transition:transform .35s cubic-bezier(.2,.7,.2,1)}
.nbc-stage:hover .nbc-paper{transform:translateY(-4px) rotate(-.6deg)}
.nbc-paper:before{content:'';position:absolute;left:0;right:0;top:0;height:4px;background:linear-gradient(90deg,#f04353,#f0b95b)}
.nbc-paper strong{display:block;font-size:15px;line-height:1.3;overflow-wrap:anywhere}
.nbc-paper .nbc-sub{font-size:9.5px;color:#666;margin:5px 0 10px;letter-spacing:1.4px;text-transform:uppercase;font-weight:700}
.nbc-paper svg{max-width:100%;height:auto;display:block;margin:0 auto}
.nbc-paper.no-name strong{display:none}
.nbc-paper.no-name .nbc-sub{margin-top:2px}
.nbc-stage-tag{position:absolute;left:14px;top:12px;font-size:10px;letter-spacing:1.6px;font-weight:800;text-transform:uppercase;color:#6f7384}

/* Mini hoja */
.nbc-sheetwrap{margin-top:18px;padding-top:18px;border-top:1px solid var(--line)}
.nbc-sheet-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;font-size:12px;font-weight:750;color:#c3c6d3}
.nbc-sheet-top small{color:var(--muted);font-weight:600;font-size:11px}
.nbc-mini{display:grid;gap:5px;padding:12px;border-radius:12px;background:#f3f3f6;max-height:150px;overflow:hidden;position:relative}
.nbc-mini:after{content:'';position:absolute;left:0;right:0;bottom:0;height:34px;background:linear-gradient(transparent,#f3f3f6);pointer-events:none}
.nbc-mini b{display:block;height:20px;border-radius:3px;background:repeating-linear-gradient(90deg,#222 0 2px,#fff 2px 4px,#222 4px 5px,#fff 5px 8px);border:1px dashed #bbb;background-clip:padding-box}

/* Impresión */
.nbc-print-sheet{display:none}
@media(max-width:900px){.nbc-grid{grid-template-columns:1fr}.nbc-hero{padding:22px}}
@media(max-width:520px){.nbc-panel{padding:18px}.nbc-actions .row{grid-template-columns:1fr}.nbc-summary strong{font-size:17px}}
@media print{
  @page{size:auto;margin:8mm}
  html,body{background:#fff!important}
  body *{visibility:hidden!important}
  .nbc-print-sheet,.nbc-print-sheet *{visibility:visible!important}
  .nbc,.sidebar,.navbar{display:none!important}
  .nbc-print-sheet{display:grid!important;position:absolute;left:0;top:0;width:100%;grid-template-columns:repeat(var(--print-cols,2),minmax(0,1fr));gap:3mm;align-content:start}
  .nbc-print-item{width:100%;break-inside:avoid;border:1px dashed #ccc;display:flex;justify-content:center;align-items:center;padding:2mm}
  .nbc-print-item .nbc-paper{max-width:100%;padding:2mm;box-shadow:none;border-radius:0;transform:none!important}
  .nbc-print-item .nbc-paper:before{display:none}
  .nbc-print-item .nbc-paper strong{font-size:10pt}
  .nbc-print-item .nbc-paper svg{width:100%}
  .nbc-print-item .nbc-sub{font-size:7pt}
}
@media(prefers-reduced-motion:reduce){.nbc *,.nbc-in{animation:none!important;transition:none!important}}
</style>

<div class="nbc">

  
  <header class="nbc-hero nbc-in">
    <div class="nbc-hero-in">
      <div>
        <div class="nbc-kicker"><i></i>NANOS / Etiquetado</div>
        <h1>Código de <span>barras</span></h1>
        <div class="nbc-chips">
          <span class="nbc-chip" title="<?php echo e($producto->nombre); ?>"><?php echo $svg('tag',15); ?><span><?php echo e($producto->nombre); ?></span></span>
          <span class="nbc-chip mono"><?php echo $svg('code',15); ?><?php echo e($producto->codigo_interno); ?></span>
        </div>
      </div>
      <a class="nbc-btn ghost" href="<?php echo e(route('admin.productos.show', $producto)); ?>"><?php echo $svg('back',17); ?> Volver al producto</a>
    </div>
  </header>

  <div class="nbc-grid">

    
    <section class="nbc-panel nbc-in" style="animation-delay:60ms" aria-labelledby="nbc-prep-title">
      <div class="nbc-ph"><div><h2 id="nbc-prep-title">Preparar etiquetas</h2><p>Elige el código, la cantidad y el formato de la hoja</p></div></div>

      <?php if($seleccionado): ?>
        <div class="nbc-field">
          <label class="nbc-label" for="barcode-select">Código registrado <small><?php echo e(count($codigos)); ?> disponible<?php echo e(count($codigos) === 1 ? '' : 's'); ?></small></label>
          <select class="nbc-select" id="barcode-select">
            <?php $__currentLoopData = $codigos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $codigo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($codigo->id); ?>" data-code="<?php echo e($codigo->codigo); ?>" <?php if($seleccionado->id === $codigo->id): echo 'selected'; endif; ?>>
                <?php echo e($codigo->codigo); ?><?php echo e($codigo->es_principal ? ' (principal)' : ''); ?>

              </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>

        <div class="nbc-field">
          <label class="nbc-label" for="barcode-qty">Cantidad de etiquetas <small>máx. 100</small></label>
          <div class="nbc-step">
            <button type="button" id="qty-minus" aria-label="Disminuir cantidad">−</button>
            <input id="barcode-qty" type="number" min="1" max="100" value="1" inputmode="numeric">
            <button type="button" id="qty-plus" aria-label="Aumentar cantidad">+</button>
          </div>
          <div class="nbc-quick" aria-label="Cantidades rápidas">
            <button type="button" data-q="1">1</button><button type="button" data-q="6">6</button><button type="button" data-q="12">12</button><button type="button" data-q="24">24</button><button type="button" data-q="50">50</button>
          </div>
        </div>

        <div class="nbc-field">
          <span class="nbc-label" id="cols-label">Columnas por hoja</span>
          <div class="nbc-seg" role="radiogroup" aria-labelledby="cols-label">
            <label><input type="radio" name="barcode-cols" value="1"><span><i style="grid-template-columns:1fr"><b></b><b></b></i>1 columna</span></label>
            <label><input type="radio" name="barcode-cols" value="2" checked><span><i style="grid-template-columns:1fr 1fr"><b></b><b></b><b></b><b></b></i>2 columnas</span></label>
            <label><input type="radio" name="barcode-cols" value="3"><span><i style="grid-template-columns:1fr 1fr 1fr"><b></b><b></b><b></b><b></b><b></b><b></b></i>3 columnas</span></label>
          </div>
        </div>

        <div class="nbc-field">
          <label class="nbc-switch" for="barcode-showname">
            <span>Mostrar nombre del producto<small>Aparece sobre el código en la etiqueta</small></span>
            <input type="checkbox" id="barcode-showname" checked>
            <span class="tg" aria-hidden="true"></span>
          </label>
        </div>

        <div class="nbc-summary" aria-live="polite">
          <div><strong id="sum-qty">1</strong><small>etiquetas</small></div>
          <div><strong id="sum-cols">2</strong><small>columnas</small></div>
          <div><strong id="sum-rows">1</strong><small>filas aprox.</small></div>
        </div>

        <div class="nbc-actions">
          <button type="button" class="nbc-btn lg block" id="barcode-print"><?php echo $svg('print',19); ?> Imprimir etiquetas</button>
          <div class="row">
            <button type="button" class="nbc-btn ghost" id="barcode-save"><?php echo $svg('dl',17); ?> Guardar SVG</button>
            <button type="button" class="nbc-btn ghost" id="barcode-png"><?php echo $svg('img',17); ?> Guardar PNG</button>
          </div>
          <button type="button" class="nbc-btn ghost" id="barcode-copy"><?php echo $svg('copy',17); ?> <span id="copy-text">Copiar código</span></button>
        </div>

        <p class="nbc-note"><?php echo $svg('info',17); ?><span>Código interno Code 128. Imprime al 100 % de escala y verifica una etiqueta con tu lector antes de usarla.</span></p>
        <p class="nbc-error" id="barcode-error" role="alert" aria-live="polite" hidden></p>
      <?php else: ?>
        <div class="nbc-empty"><?php echo $svg('alert',38); ?>Este producto no tiene un código registrado.<br>Revisa el registro del producto para asignarlo.</div>
      <?php endif; ?>
    </section>

    
    <section class="nbc-panel nbc-in" style="animation-delay:120ms" aria-labelledby="nbc-preview-title">
      <div class="nbc-ph"><div><h2 id="nbc-preview-title">Vista previa</h2><p>Así se verá cada etiqueta impresa</p></div></div>

      <div class="nbc-stage">
        <span class="nbc-stage-tag">Etiqueta</span>
        <div class="nbc-paper" id="barcode-paper">
          <strong><?php echo e($producto->nombre); ?></strong>
          <div class="nbc-sub">Minisúper NANOS</div>
          <svg id="barcode-preview" aria-label="Código de barras"></svg>
        </div>
      </div>

      <?php if($seleccionado): ?>
        <div class="nbc-sheetwrap">
          <div class="nbc-sheet-top"><span>Distribución en la hoja</span><small id="mini-info">1 etiqueta</small></div>
          <div class="nbc-mini" id="barcode-mini" aria-hidden="true"></div>
        </div>
      <?php endif; ?>
    </section>
  </div>
</div>

<div class="nbc-print-sheet" id="barcode-print-sheet" aria-hidden="true"></div>


<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
(function(){
  const select = document.getElementById('barcode-select');
  if (!select) return;

  const $ = id => document.getElementById(id);
  const preview = $('barcode-preview'), paper = $('barcode-paper'), error = $('barcode-error');
  const sheet = $('barcode-print-sheet'), qtyInput = $('barcode-qty'), showName = $('barcode-showname');
  const mini = $('barcode-mini'), productName = <?php echo json_encode($producto->nombre, 15, 512) ?>;

  const cols = () => Number(document.querySelector('input[name="barcode-cols"]:checked')?.value) || 2;

  function showError(m){
    if (!error) return;
    error.innerHTML = m ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 2 20h20L12 3Z"/><path d="M12 10v4M12 17h.01"/></svg><span></span>' : '';
    if (m) error.querySelector('span').textContent = m;
    error.hidden = !m;
  }

  const currentCode = () => select.selectedOptions[0]?.dataset.code || '';

  function draw(){
    showError('');
    if (typeof JsBarcode === 'undefined'){
      showError('No se cargó la librería de códigos de barras. Revisa tu conexión a internet o instálala localmente.');
      return false;
    }
    const code = currentCode();
    if (!code){ showError('No hay un código válido seleccionado.'); return false; }
    try{
      JsBarcode(preview, code, {format:'CODE128',lineColor:'#000',background:'#fff',width:2,height:70,margin:8,displayValue:true,fontSize:15});
      return true;
    }catch(e){
      showError('No se pudo representar este código en Code 128.');
      return false;
    }
  }

  function qty(){
    const n = Number(qtyInput.value) || 1;
    const v = Math.min(100, Math.max(1, Math.round(n)));
    if (String(v) !== qtyInput.value) qtyInput.value = String(v);
    return v;
  }

  function refresh(){
    const q = qty(), c = cols(), rows = Math.ceil(q / c);
    $('sum-qty').textContent = q;
    $('sum-cols').textContent = c;
    $('sum-rows').textContent = rows;
    $('mini-info').textContent = q + (q === 1 ? ' etiqueta' : ' etiquetas') + ' · ' + c + (c === 1 ? ' col.' : ' cols.');
    mini.style.gridTemplateColumns = 'repeat(' + c + ',minmax(0,1fr))';
    mini.replaceChildren(...Array.from({length: Math.min(q, 18)}, () => document.createElement('b')));
    paper.classList.toggle('no-name', !showName.checked);
  }

  function buildLabel(){
    const item = document.createElement('div');
    item.className = 'nbc-print-item';
    const p = document.createElement('div');
    p.className = 'nbc-paper' + (showName.checked ? '' : ' no-name');
    const name = document.createElement('strong');
    name.textContent = productName;
    const sub = document.createElement('div');
    sub.className = 'nbc-sub';
    sub.textContent = 'Minisúper NANOS';
    const clone = preview.cloneNode(true);
    clone.removeAttribute('id');
    p.append(name, sub, clone);
    item.append(p);
    return item;
  }

  function download(blob, filename){
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url; a.download = filename; a.click();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
  }
  const safeCode = () => currentCode().replace(/[^a-zA-Z0-9_-]/g, '_') || 'etiqueta';

  // Eventos
  select.addEventListener('change', draw);
  qtyInput.addEventListener('input', refresh);
  qtyInput.addEventListener('change', refresh);
  showName.addEventListener('change', refresh);
  document.querySelectorAll('input[name="barcode-cols"]').forEach(r => r.addEventListener('change', refresh));
  $('qty-minus').addEventListener('click', () => { qtyInput.value = qty() - 1; refresh(); });
  $('qty-plus').addEventListener('click', () => { qtyInput.value = qty() + 1; refresh(); });
  document.querySelectorAll('.nbc-quick button').forEach(b => b.addEventListener('click', () => { qtyInput.value = b.dataset.q; refresh(); }));
  qtyInput.addEventListener('keydown', e => { if (e.key === 'Enter'){ e.preventDefault(); $('barcode-print').click(); } });

  $('barcode-print').addEventListener('click', () => {
    if (!draw()) return;
    const q = qty();
    sheet.style.setProperty('--print-cols', String(cols()));
    sheet.replaceChildren();
    const frag = document.createDocumentFragment();
    for (let i = 0; i < q; i++) frag.append(buildLabel());
    sheet.append(frag);
    window.print();
  });

  $('barcode-save').addEventListener('click', () => {
    if (!draw()) return;
    const svg = new XMLSerializer().serializeToString(preview);
    download(new Blob([svg], {type:'image/svg+xml;charset=utf-8'}), 'NANOS-' + safeCode() + '.svg');
  });

  $('barcode-png').addEventListener('click', () => {
    if (!draw()) return;
    const w = parseFloat(preview.getAttribute('width')) || 300;
    const h = parseFloat(preview.getAttribute('height')) || 120;
    const scale = 3;
    const img = new Image();
    img.onload = () => {
      const cv = document.createElement('canvas');
      cv.width = w * scale; cv.height = h * scale;
      const ctx = cv.getContext('2d');
      ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, cv.width, cv.height);
      ctx.drawImage(img, 0, 0, cv.width, cv.height);
      cv.toBlob(b => b && download(b, 'NANOS-' + safeCode() + '.png'), 'image/png');
    };
    img.onerror = () => showError('No se pudo generar la imagen PNG.');
    img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(new XMLSerializer().serializeToString(preview));
  });

  $('barcode-copy').addEventListener('click', async () => {
    const t = $('copy-text'), code = currentCode();
    try{
      await navigator.clipboard.writeText(code);
      t.textContent = '¡Copiado!';
    }catch(e){
      t.textContent = 'No se pudo copiar';
    }
    setTimeout(() => t.textContent = 'Copiar código', 1500);
  });

  draw();
  refresh();
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/admin/productos/codigo-barra.blade.php ENDPATH**/ ?>