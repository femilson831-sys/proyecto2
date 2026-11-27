
<?php $__env->startSection('title', 'Crear pesaje'); ?>
<?php $__env->startSection('breadcrumb', 'Nuevo pesaje'); ?>

<?php $__env->startPush('styles'); ?>
<style>

:root{

  --red:#e11d2e;--red-hi:#ff2d3f;--red-dark:#8f0a16;--red-soft:rgba(225,29,46,.10);

  --ink:#0b0c0e;--ink-1:#111216;--ink-2:#171921;--ink-3:#1e2029;--ink-4:#2a2d38;

  --line:#2a2d38;--line-2:#23262f;

  --text:#eceef2;--text-2:#b7bac4;--text-3:#7d818d;--text-4:#5a5e6a;

  --bg:#0a0b0d;

  --radius:16px;--radius-sm:12px;--radius-xs:9px;

  --shadow-sm:0 1px 2px rgba(0,0,0,.4);

  --shadow-md:0 10px 30px rgba(0,0,0,.45);

  --shadow-lg:0 24px 60px rgba(0,0,0,.55);

  --shadow-red:0 8px 24px rgba(225,29,46,.35);

  --font:'Inter',system-ui,-apple-system,'Segoe UI',Roboto,Arial,sans-serif;

  --mono:'JetBrains Mono','SF Mono',ui-monospace,Consolas,monospace;

}
.title{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;margin:30px 0 22px}

.title h1{

  font-size:28px;margin:0 0 6px;letter-spacing:-.8px;font-weight:750;

  background:linear-gradient(180deg,#fff 0%,#b7bac4 100%);

  -webkit-background-clip:text;background-clip:text;color:transparent;

}

.title p{margin:0;color:var(--text-3);font-size:13.5px;max-width:560px}

/* ============ BUTTONS ============ */

.btn{

  padding:11px 18px;border-radius:10px;font-weight:650;font-size:13.5px;

  display:inline-flex;justify-content:center;align-items:center;gap:8px;

  transition:transform .08s,background .15s,box-shadow .15s,border-color .15s;

  border:1px solid transparent;letter-spacing:.1px;

}

.btn:active:not(:disabled){transform:translateY(1px)}

.btn-red{

  background:linear-gradient(180deg,var(--red) 0%,var(--red-dark) 100%);

  color:#fff;box-shadow:var(--shadow-red);

  border-color:rgba(255,255,255,.08);

}

.btn-red:hover:not(:disabled){background:linear-gradient(180deg,var(--red-hi) 0%,var(--red) 100%)}

.btn-dark{background:var(--ink-2);color:#fff;border-color:var(--line)}

.btn-dark:hover:not(:disabled){background:var(--ink-3);border-color:var(--ink-4)}

.btn-outline{background:transparent;border:1px solid var(--line);color:var(--text-2)}

.btn-outline:hover:not(:disabled){border-color:var(--ink-4);background:var(--ink-2);color:#fff}

.btn:disabled{background:var(--ink-3);color:var(--text-4);border-color:var(--line-2);box-shadow:none}

/* ============ ALERTS ============ */

.alerts{display:flex;flex-direction:column;gap:10px;margin-bottom:18px}

.success{

  background:linear-gradient(180deg,rgba(31,86,55,.25) 0%,rgba(31,86,55,.10) 100%);

  border:1px solid rgba(74,222,128,.28);border-radius:var(--radius);padding:16px 18px;

}

.success b{color:#7ee0a0;font-size:14px}

.success p{margin:6px 0 0;color:#a7e5c0;font-size:13px}

.success .actions{display:flex;gap:9px;flex-wrap:wrap;margin-top:12px}

.success .actions a{font-size:12.5px;padding:9px 14px}

.notice{

  padding:12px 15px;border-radius:var(--radius-xs);

  background:var(--ink-2);border:1px solid var(--line);color:var(--text-2);font-size:13px;

}

.notice.error{

  background:var(--red-soft);border-color:rgba(225,29,46,.35);color:#ff8b96;

}

.notice.error div+div{margin-top:4px}

/* ============ WORKSPACE ============ */

.workspace{

  display:grid;grid-template-columns:minmax(0,1.7fr) minmax(340px,.85fr);

  gap:20px;align-items:start;

}

.stack{display:grid;gap:18px}

/* ============ CARDS ============ */

.card{

  background:linear-gradient(180deg,var(--ink-1) 0%,#0d0e12 100%);

  border:1px solid var(--line-2);border-radius:var(--radius);

  box-shadow:var(--shadow-md);overflow:hidden;

  position:relative;

}

.card::before{

  content:'';position:absolute;inset:0 0 auto 0;height:1px;

  background:linear-gradient(90deg,transparent,rgba(255,255,255,.08),transparent);

  pointer-events:none;

}

.card-head{

  padding:18px 22px;border-bottom:1px solid var(--line-2);

  display:flex;align-items:center;justify-content:space-between;gap:12px;

  background:rgba(255,255,255,.01);

}

.card-head h2{font-size:14.5px;margin:0;font-weight:700;letter-spacing:-.2px;color:#fff}

.card-head small{display:block;color:var(--text-3);font-size:12px;margin-top:3px;font-weight:400}

.card-body{padding:22px}

/* ============ SELECTED PRODUCT ============ */

.selected{

  display:flex;gap:18px;align-items:center;

  background:linear-gradient(135deg,rgba(225,29,46,.10) 0%,rgba(225,29,46,.03) 100%);

  border:1px solid rgba(225,29,46,.24);border-radius:13px;padding:18px;

  position:relative;overflow:hidden;

}

.selected::before{

  content:'';position:absolute;left:0;top:0;bottom:0;width:3px;

  background:linear-gradient(180deg,var(--red-hi),var(--red-dark));

}

.selected-photo{

  width:92px;height:92px;object-fit:cover;border-radius:12px;

  border:1px solid rgba(225,29,46,.30);background:var(--ink-3);flex:none;

  box-shadow:0 6px 18px rgba(0,0,0,.4);

}

.photo-placeholder{

  display:grid;place-items:center;background:var(--ink-3);color:var(--text-4);

  font-size:10.5px;text-align:center;line-height:1.2;padding:6px;

  border:1px dashed var(--line);

}

.selected-info{flex:1;min-width:0}

.selected-info .label{

  font-size:10.5px;letter-spacing:1.2px;color:#ff8b96;

  font-weight:700;text-transform:uppercase;

}

.selected-info .name{

  font-size:18px;font-weight:750;margin:5px 0 4px;letter-spacing:-.3px;

  line-height:1.25;color:#fff;

}

.selected-info .meta{color:var(--text-3);font-size:12.5px}

.selected-price{text-align:right;flex:none}

.selected-price .cap{font-size:11px;color:var(--text-3);margin-bottom:3px}

.selected-price .val{

  font-size:22px;font-weight:850;letter-spacing:-.5px;

  background:linear-gradient(180deg,#fff,var(--red-hi));

  -webkit-background-clip:text;background-clip:text;color:transparent;

  font-variant-numeric:tabular-nums;

}

/* ============ FORM FIELDS ============ */

.fields{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:20px}

.field{display:grid;gap:7px}

.field label{font-size:12.5px;font-weight:650;color:var(--text-2)}

.field label span{font-weight:400;color:var(--text-3)}

.input{

  width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:10px;

  background:var(--ink-2);color:#fff;min-height:46px;

  transition:border-color .15s,box-shadow .15s,background .15s;

  font-variant-numeric:tabular-nums;

}

.input::placeholder{color:var(--text-4)}

.input:hover{border-color:var(--ink-4)}

.input:focus{

  outline:none;border-color:var(--red);

  box-shadow:0 0 0 3px rgba(225,29,46,.22);

  background:var(--ink-3);

}

.input[readonly]{

  background:rgba(225,29,46,.06);color:#ff8b96;font-weight:750;

  border-color:rgba(225,29,46,.24);cursor:default;

}

select.input{

  appearance:none;background-image:

    linear-gradient(45deg,transparent 50%,var(--text-3) 50%),

    linear-gradient(135deg,var(--text-3) 50%,transparent 50%);

  background-position:calc(100% - 18px) 52%,calc(100% - 13px) 52%;

  background-size:5px 5px,5px 5px;background-repeat:no-repeat;

  padding-right:36px;

}

.line{height:1px;background:var(--line-2);margin:22px 0}

.helper{color:var(--text-3);font-size:12px;margin:12px 0 0}

.helper.error{color:#ff8b96}

/* ============ SUMMARY ============ */

.summary{

  background:linear-gradient(160deg,#141620 0%,#0a0b0d 100%);

  border:1px solid var(--line);border-radius:var(--radius);

  padding:24px;box-shadow:var(--shadow-lg);position:sticky;top:20px;

  overflow:hidden;

}

.summary::before{

  content:'';position:absolute;top:-1px;left:0;right:0;height:2px;

  background:linear-gradient(90deg,transparent,var(--red-hi),transparent);

  opacity:.9;

}

.summary::after{

  content:'';position:absolute;top:-80px;right:-80px;width:200px;height:200px;

  background:radial-gradient(circle,rgba(225,29,46,.18),transparent 70%);

  pointer-events:none;

}

.summary h2{font-size:15px;margin:0 0 4px;font-weight:700;color:#fff}

.summary .sub{color:var(--text-3);font-size:12px}

.summary-line{

  display:flex;justify-content:space-between;align-items:baseline;

  color:var(--text-2);margin-top:14px;font-size:13px;gap:10px;

}

.summary-line span{flex:none}

.summary-line b{

  color:#fff;font-weight:700;text-align:right;

  font-variant-numeric:tabular-nums;

  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;

  max-width:60%;

}

.summary hr{border:0;border-top:1px solid var(--line);margin:18px 0}

.total-cap{font-size:11px;color:var(--text-3);letter-spacing:1.4px;font-weight:700}

.total{

  font-size:36px;font-weight:900;letter-spacing:-1.2px;margin-top:4px;

  line-height:1.1;font-variant-numeric:tabular-nums;

  background:linear-gradient(180deg,#fff,var(--red-hi));

  -webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;

}

.summary small{color:var(--text-3);font-size:11.5px}

.authorize{

  display:flex;gap:11px;align-items:flex-start;margin:18px 0 6px;

  padding:14px;background:var(--ink-2);border:1px solid var(--line);

  border-radius:11px;cursor:pointer;transition:border-color .15s,background .15s;

}

.authorize:hover{background:var(--ink-3);border-color:var(--ink-4)}

.authorize input{

  width:17px;height:17px;accent-color:var(--red-hi);flex:none;margin-top:1px;

  cursor:pointer;

}

.authorize span{font-size:12.5px;color:var(--text-2);line-height:1.45}

.authorize span b{color:#fff}

.summary .btn{width:100%;margin-top:16px;padding:13px;font-size:14px}

.summary .hint{color:var(--text-4);font-size:11px;line-height:1.5;margin:12px 0 0}

/* ============ DRAWER ============ */

.product-overlay{

  display:none;position:fixed;inset:0;background:rgba(5,6,8,.7);

  z-index:110;backdrop-filter:blur(3px);

  animation:fadeIn .2s ease;

}

.product-overlay.open{display:block}

@keyframes fadeIn{from{opacity:0}to{opacity:1}}

.drawer{

  position:fixed;z-index:111;top:0;right:0;bottom:0;width:min(580px,100vw);

  background:var(--ink-1);transform:translateX(105%);

  transition:transform .28s cubic-bezier(.4,0,.2,1);

  display:flex;flex-direction:column;

  box-shadow:-24px 0 70px rgba(0,0,0,.6);

  border-left:1px solid var(--line);

}

.drawer.open{transform:translateX(0)}

.drawer-head{

  background:linear-gradient(180deg,var(--ink-2) 0%,var(--ink-1) 100%);

  border-bottom:1px solid var(--line);padding:22px 24px;

  display:flex;justify-content:space-between;align-items:center;gap:12px;

}

.drawer-head h2{margin:0;font-size:16px;color:#fff}

.drawer-head small{color:var(--text-3);font-size:12px;display:block;margin-top:2px}

.close{

  background:var(--ink-3);border:1px solid var(--line);color:#fff;border-radius:9px;

  font-size:20px;width:36px;height:36px;display:grid;place-items:center;

  transition:background .15s,border-color .15s;

}

.close:hover{background:var(--ink-4);border-color:var(--ink-4)}

.filters{

  padding:18px 22px;display:grid;grid-template-columns:1fr 1fr;gap:12px;

  border-bottom:1px solid var(--line);background:var(--ink-1);

}

.filters .wide{grid-column:1/-1}

.results{overflow-y:auto;flex:1;padding:14px 18px;scrollbar-width:thin;scrollbar-color:var(--ink-4) transparent}

.results::-webkit-scrollbar{width:8px}

.results::-webkit-scrollbar-thumb{background:var(--ink-4);border-radius:8px}

.product-card{

  display:flex;gap:13px;align-items:center;padding:13px;

  border:1px solid var(--line-2);border-radius:12px;margin-bottom:10px;

  background:var(--ink-2);

  transition:border-color .15s,background .15s,transform .08s;

}

.product-card:hover{border-color:rgba(225,29,46,.35);background:var(--ink-3)}

.product-card h3{margin:0 0 3px;font-size:13.5px;font-weight:650;letter-spacing:-.1px;color:#fff}

.product-card small{display:block;color:var(--text-3);font-size:11.5px;line-height:1.4}

.product-card strong{color:#ff8b96;font-size:13px;display:block;margin-top:4px;font-variant-numeric:tabular-nums}

.product-card button{

  background:linear-gradient(180deg,var(--red) 0%,var(--red-dark) 100%);

  border:1px solid rgba(255,255,255,.08);color:#fff;border-radius:9px;

  padding:9px 14px;font-weight:650;font-size:12.5px;flex:none;

  transition:background .15s,opacity .15s;box-shadow:var(--shadow-red);

}

.product-card button:hover:not(:disabled){background:linear-gradient(180deg,var(--red-hi) 0%,var(--red) 100%)}

.product-card button:disabled{background:var(--ink-3);box-shadow:none;color:var(--text-4);border-color:var(--line)}

.product-photo{

  width:56px;height:56px;object-fit:cover;border:1px solid var(--line);

  border-radius:10px;background:var(--ink-3);flex:none;

}

.drawer-foot{

  padding:12px 22px;border-top:1px solid var(--line);

  font-size:12px;color:var(--text-3);background:var(--ink-2);

}

@media(max-width:1150px){.workspace{grid-template-columns:1fr}.summary{position:static}}
@media(max-width:600px){.title,.selected{flex-direction:column;align-items:flex-start}.fields,.filters{grid-template-columns:1fr}.card-body{padding:16px}.title .btn{width:100%}}
.label-dialog{width:min(450px,95vw);max-height:90vh;padding:16px;background:#17191f;color:white;border:1px solid #45454d;border-radius:14px}.label-dialog::backdrop{background:#0009}.label-dialog iframe{width:100%;height: min(62vh,540px);border:0;background:white;border-radius:8px}.label-actions{display:flex;gap:10px;justify-content:flex-end;margin-top:12px}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="title">

      <div>

        <h1>Crear nuevo pesaje</h1>

        <p>Una etiqueta = un producto. Selecciona el artículo, registra el peso y confirma la autorización del cliente.</p>

      </div>

      <button type="button" class="btn btn-red" id="openProducts">

        ▦ &nbsp; Buscar producto

      </button>

    </section>

    <div class="alerts">

      <?php if(session('pesaje_creado')): ?>

        <?php ($creado = session('pesaje_creado')); ?>

        <div class="success" role="status">

          <b>✓ Pesaje confirmado y guardado correctamente</b>

          <p>

            N.º <?php echo e($creado['numero']); ?> · <?php echo e($creado['producto']); ?>


            · <?php echo e($creado['peso_total']); ?> · <strong>Bs <?php echo e($creado['importe_total']); ?></strong>

          </p>

          <div class="actions">

            <a class="btn btn-dark" data-print-label

               href="<?php echo e(route('pesaje.imprimir', ['pesaje' => $creado['id']])); ?>">

              ▥ Ver / imprimir etiqueta

            </a>

            <a class="btn btn-outline" href="<?php echo e(route('pesaje.create')); ?>">+ Nuevo pesaje</a>

          </div>

        </div>

      <?php endif; ?>

    </div>

    <form method="POST" action="<?php echo e(route('pesaje.store')); ?>" id="pesajeForm" novalidate>

      <?php echo csrf_field(); ?>

      <input type="hidden" name="cliente_autoriza" id="autorizacionHidden" value="0">

      <input type="hidden" name="producto_id" id="productoIdHidden" value="">

      <input type="hidden" name="peso" id="pesoHidden" value="">

      <div class="workspace">

        

        <div class="stack">

          

          <section class="card">

            <div class="card-head">

              <div>

                <h2>01 · Producto y peso</h2>

                <small>Selecciona el artículo y registra la cantidad pesada.</small>

              </div>

              <button class="btn btn-outline" type="button" id="openProductsSecondary">

                Buscar producto

              </button>

            </div>

            <div class="card-body">

              <div class="selected">

                <div style="flex:none">

                  <div class="selected-photo photo-placeholder" id="selectedNoPhoto">Sin imagen</div>

                  <img id="selectedPhoto" class="selected-photo" alt="" style="display:none" loading="lazy">

                </div>

                <div class="selected-info">

                  <div class="label">Producto seleccionado</div>

                  <div class="name" id="selectedName">Ninguno</div>

                  <div class="meta" id="selectedMeta">Presiona «Buscar producto» para comenzar.</div>

                </div>

                <div class="selected-price">

                  <div class="cap">Precio por unidad</div>

                  <div class="val" id="selectedPrice">Bs 0,00</div>

                </div>

              </div>

              <div class="fields">

                <div class="field">

                  <label for="weight">Peso del producto <span id="weightUnit">(unidad)</span></label>

                  <input id="weight" class="input" type="number" inputmode="decimal"

                         min="0.001" max="99999.999" step="0.001" placeholder="Ej. 1.250">

                </div>

                <div class="field">

                  <label>Importe calculado</label>

                  <input class="input" id="calculated" readonly value="Bs 0,00">

                </div>

              </div>

              <p class="helper error" id="errorProduct" style="display:none"></p>

            </div>

          </section>

        </div>

        

        <div class="stack">

          <section class="summary">

            <h2>Resumen del pesaje</h2>

            <div class="sub">Una sola etiqueta por producto.</div>

            <div class="summary-line"><span>Producto</span><b id="sumProduct">—</b></div>

            <div class="summary-line"><span>Peso</span><b id="sumWeight">0,000 —</b></div>

            <div class="summary-line"><span>Precio unitario</span><b id="sumPrice">Bs 0,00</b></div>

            <hr>

            <div class="total-cap">TOTAL</div>

            <div class="total" id="sumMoney">Bs 0,00</div>

            <label class="authorize">

              <input type="checkbox" id="authorized">

              <span>El cliente revisó el peso y el importe y <b>autorizó el pesaje</b>.</span>

            </label>

            <button class="btn btn-red" type="submit" id="confirm" disabled>

              ✓ Confirmar y guardar pesaje

            </button>

            <p class="hint">

              Al guardar se genera un código de barras para escanear en Caja.

              El importe se recalcula y valida en el servidor.

            </p>

          </section>

        </div>

      </div>

    </form>

  

<div class="product-overlay" id="productOverlay"></div>

<aside class="drawer" id="drawer" role="dialog" aria-modal="true"

       aria-labelledby="drawerTitle" aria-hidden="true">

  <div class="drawer-head">

    <div>

      <h2 id="drawerTitle">Productos pesables</h2>

      <small>Busca por nombre, categoría o código</small>

    </div>

    <button type="button" class="close" id="closeProducts" aria-label="Cerrar panel">×</button>

  </div>

  <div class="filters">

    <div class="field wide">

      <label for="search">Buscar producto</label>

      <input id="search" class="input" type="search" placeholder="Nombre o código del producto">

    </div>

    <div class="field">

      <label for="category">Categoría</label>

      <select id="category" class="input">

        <option value="">Todas las categorías</option>

      </select>

    </div>

    <div class="field">

      <label for="searchMode">Buscar por</label>

      <select id="searchMode" class="input">

        <option value="all">Nombre o código</option>

        <option value="name">Nombre</option>

        <option value="code">Código</option>

      </select>

    </div>

  </div>

  <div class="results" id="results"></div>

  <div class="drawer-foot" id="resultsCount">

    Solo productos activos que permiten pesaje y tienen precio vigente.

  </div>

</aside>

<dialog id="printDialog" class="label-dialog" aria-label="Vista previa de etiqueta">
<h2>Etiqueta de pesaje</h2>
<iframe id="printFrame" title="Etiqueta de pesaje"></iframe>
<div class="label-actions"><button type="button" class="btn btn-outline" id="closeLabel">Cerrar</button><button type="button" class="btn btn-red" id="printLabel" disabled>Imprimir etiqueta</button></div>
</dialog>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>

(() => {

  'use strict';

  const catalogo = <?php echo e(\Illuminate\Support\Js::from($productos)); ?>;

  const $ = id => document.getElementById(id);

  const dinero = n => 'Bs ' + Number(n || 0).toLocaleString('es-BO', {minimumFractionDigits:2, maximumFractionDigits:2});

  const numero = (n, d) => Number(n || 0).toLocaleString('es-BO', {minimumFractionDigits:d, maximumFractionDigits:d});

  const escape = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

  let seleccionado = null;

  let pesoActual = 0;

  /* ---------- Drawer ---------- */

  const drawer = $('drawer'), overlay = $('productOverlay');

  let lastFocus = null;

  function open() {

    lastFocus = document.activeElement;

    drawer.classList.add('open'); overlay.classList.add('open');

    drawer.setAttribute('aria-hidden', 'false');

    document.body.style.overflow = 'hidden';

    filtrar(); $('search').focus();

  }

  function close() {

    drawer.classList.remove('open'); overlay.classList.remove('open');

    drawer.setAttribute('aria-hidden', 'true');

    document.body.style.overflow = '';

    lastFocus?.focus();

  }

  $('openProducts').addEventListener('click', open);

  $('openProductsSecondary').addEventListener('click', open);

  $('closeProducts').addEventListener('click', close);

  overlay.addEventListener('click', close);

  document.addEventListener('keydown', e => {

    if (e.key === 'Escape' && drawer.classList.contains('open')) close();

  });

  /* ---------- Categorías ---------- */

  const categorias = [...new Set(catalogo.map(p => p.categoria || 'Sin categoría'))]

    .sort((a, b) => a.localeCompare(b, 'es'));

  categorias.forEach(c => {

    const op = document.createElement('option'); op.value = c; op.textContent = c;

    $('category').append(op);

  });

  /* ---------- Filtro productos ---------- */

  function filtrar() {

    const q = $('search').value.trim().toLocaleLowerCase();

    const cat = $('category').value;

    const mode = $('searchMode').value;

    const encontrados = catalogo.filter(p => {

      const n = String(p.nombre).toLocaleLowerCase();

      const c = String(p.codigo).toLocaleLowerCase();

      const okCat = !cat || (p.categoria || 'Sin categoría') === cat;

      const okQ = !q || (mode === 'name' ? n.includes(q)

                            : mode === 'code' ? c.includes(q)

                            : n.includes(q) || c.includes(q));

      return okCat && okQ;

    });

    const results = $('results'); results.replaceChildren();

    if (!encontrados.length) {

      results.innerHTML = '<p class="notice">No hay productos que coincidan. Revisa el nombre, código o categoría.</p>';

    }

    encontrados.forEach(p => {

      const item = document.createElement('article');

      item.className = 'product-card';

      const yaSel = seleccionado && Number(seleccionado.id) === Number(p.id);

      item.innerHTML = `

        ${p.imagen

          ? `<img class="product-photo" src="${escape(p.imagen)}" alt="${escape(p.nombre)}" loading="lazy" onerror="this.style.display='none'">`

          : '<div class="product-photo photo-placeholder">Sin foto</div>'}

        <div style="flex:1;min-width:0">

          <h3>${escape(p.nombre)}</h3>

          <small>${escape(p.categoria || 'Sin categoría')} · Código ${escape(p.codigo)} · ${escape(p.unidad)}</small>

          <strong>${dinero(p.precio)} / ${escape(p.unidad)}</strong>

        </div>

        <button type="button" ${yaSel ? 'disabled' : ''}>${yaSel ? 'Seleccionado' : 'Elegir'}</button>`;

      item.querySelector('button').addEventListener('click', () => elegir(p));

      results.append(item);

    });

    $('resultsCount').textContent = `${encontrados.length} producto(s) disponibles · Solo pesables con precio vigente.`;

  }

  ['search', 'category', 'searchMode'].forEach(id =>

    $(id).addEventListener(id === 'search' ? 'input' : 'change', filtrar));

  /* ---------- Elegir producto ---------- */

  function elegir(p) {

    seleccionado = p;
    $('authorized').checked = false;

    $('selectedName').textContent = p.nombre;

    $('selectedMeta').textContent = `${p.categoria || 'Sin categoría'} · Código ${p.codigo} · ${p.unidad}`;

    $('selectedPrice').textContent = dinero(p.precio);

    $('weightUnit').textContent = '(' + p.unidad + ')';

    const img = $('selectedPhoto'), noImg = $('selectedNoPhoto');

    if (p.imagen) {

      img.src = p.imagen; img.style.display = 'block'; noImg.style.display = 'none';

      img.onerror = () => { img.style.display = 'none'; noImg.style.display = 'grid'; };

    } else {

      img.style.display = 'none'; noImg.style.display = 'grid';

    }

    $('productoIdHidden').value = p.id;

    $('weight').value = '';

    pesoActual = 0;

    actualizarResumen();

    mostrarError('');

    close();

    $('weight').focus();

  }

  /* ---------- Peso e importe ---------- */

  function calcularImporte() {

    if (!seleccionado) return 0;

    return Math.round(Number(pesoActual) * Number(seleccionado.precio) * 100) / 100;

  }

  function actualizarResumen() {

    const importe = calcularImporte();

    $('calculated').value = dinero(importe);

    $('pesoHidden').value = pesoActual > 0 ? Number(pesoActual).toFixed(3) : '';

    $('sumProduct').textContent = seleccionado ? seleccionado.nombre : '—';

    $('sumWeight').textContent = seleccionado && pesoActual > 0

      ? `${numero(pesoActual, 3)} ${seleccionado.unidad}`

      : '0,000 —';

    $('sumPrice').textContent = seleccionado ? dinero(seleccionado.precio) : 'Bs 0,00';

    $('sumMoney').textContent = dinero(importe);

    const pesoValido = pesoActual >= 0.001 && pesoActual <= 99999.999

      && Math.abs(pesoActual * 1000 - Math.round(pesoActual * 1000)) < 1e-6;

    const listo = !!seleccionado && pesoValido && $('authorized').checked;

    $('confirm').disabled = !listo;

    $('autorizacionHidden').value = $('authorized').checked ? '1' : '0';

  }

  $('weight').addEventListener('input', e => {

    $('authorized').checked = false;
    pesoActual = Number(e.target.value);

    if (!Number.isFinite(pesoActual) || pesoActual < 0) pesoActual = 0;

    actualizarResumen();

  });

  $('authorized').addEventListener('change', actualizarResumen);

  /* ---------- Errores inline ---------- */

  function mostrarError(m) {

    const el = $('errorProduct');

    el.textContent = m; el.style.display = m ? 'block' : 'none';

  }

  function validarAntesDeEnviar() {

    if (!seleccionado) { mostrarError('Selecciona un producto antes de continuar.'); return false; }

    if (!(pesoActual >= 0.001)) { mostrarError('El peso debe ser mayor que cero.'); return false; }

    if (pesoActual > 99999.999) { mostrarError('El peso supera el máximo permitido.'); return false; }

    if (!$('authorized').checked) { mostrarError('El cliente debe autorizar el peso y el importe.'); return false; }

    mostrarError('');

    return true;

  }

  $('pesajeForm').addEventListener('submit', e => {

    if (!validarAntesDeEnviar()) { e.preventDefault(); return; }

    $('confirm').disabled = true;

  });

  const anterior = <?php echo e(\Illuminate\Support\Js::from(old('producto_id'))); ?>;
  const anteriorPeso = <?php echo e(\Illuminate\Support\Js::from(old('peso'))); ?>;
  const recuperado = catalogo.find(p => String(p.id) === String(anterior));
  if (recuperado) { elegir(recuperado); $('weight').value = anteriorPeso ?? ''; pesoActual = Number($('weight').value) || 0; }
  actualizarResumen();
})();

(() => {
 const dialog = document.getElementById('printDialog'), frame = document.getElementById('printFrame'), print = document.getElementById('printLabel');
 let expected = '';
 document.querySelectorAll('[data-print-label]').forEach(link => link.addEventListener('click', e => {
   e.preventDefault(); const url = new URL(link.href, location.href); if(url.origin !== location.origin) return; url.searchParams.set('modal','1'); expected = url.href; print.disabled = true; dialog.showModal(); frame.src = expected;
 }));
 frame.addEventListener('load', () => { try { print.disabled = !dialog.open || frame.contentWindow.location.href !== expected || !frame.contentDocument.querySelector('.etiqueta .barcode svg'); } catch { print.disabled = true; } });
 print.addEventListener('click', () => { if (!print.disabled) { frame.contentWindow.focus(); frame.contentWindow.print(); } });
 document.getElementById('closeLabel').addEventListener('click', () => dialog.close());
 dialog.addEventListener('close', () => { expected = ''; print.disabled = true; frame.src = 'about:blank'; });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('pesaje.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/pesaje/create.blade.php ENDPATH**/ ?>