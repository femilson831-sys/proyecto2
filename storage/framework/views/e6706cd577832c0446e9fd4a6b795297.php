

<?php
    $editando = $almacen !== null;
?>

<?php $__env->startSection('title', $editando ? 'Editar almacén' : 'Registrar almacén'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .almacen-form-page {
        --f-bg: #17181c;
        --f-border: #30333d;
        --f-text: #e8e8eb;
        --f-muted: #92949c;
        display: flex;
        flex-direction: column;
        gap: 18px;
        max-width: 900px;
        margin: 0 auto;
        color: var(--f-text);
    }

    .almacen-form-header,
    .almacen-form-panel {
        border: 1px solid var(--f-border);
        border-radius: 14px;
        background: var(--f-bg);
    }

    .almacen-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 20px 22px;
    }

    .almacen-form-header span {
        color: #ff858b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .almacen-form-header h1 {
        margin: 7px 0;
        color: #fff;
        font-size: 24px;
    }

    .almacen-form-header p {
        margin: 0;
        color: var(--f-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .almacen-form-panel {
        padding: 22px;
    }

    .almacen-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .almacen-campo.completo {
        grid-column: 1 / -1;
    }

    .almacen-campo label {
        display: block;
        margin-bottom: 7px;
        color: #e3e3e7;
        font-size: 12px;
        font-weight: 700;
    }

    .almacen-campo label em {
        color: #ff777d;
        font-style: normal;
    }

    .almacen-campo input,
    .almacen-campo textarea,
    .almacen-campo select {
        width: 100%;
        min-height: 42px;
        padding: 10px 11px;
        border: 1px solid #383b45;
        border-radius: 8px;
        outline: none;
        color: var(--f-text);
        background: #202126;
        font: inherit;
        font-size: 12px;
    }

    .almacen-campo textarea {
        min-height: 90px;
        resize: vertical;
    }

    .almacen-campo input:focus,
    .almacen-campo textarea:focus,
    .almacen-campo select:focus {
        border-color: #d83a42;
        box-shadow: 0 0 0 3px rgba(227, 27, 35, .12);
    }

    .almacen-ayuda {
        display: block;
        margin-top: 6px;
        color: var(--f-muted);
        font-size: 10px;
    }

    .almacen-error {
        margin-top: 5px;
        color: #ff9297;
        font-size: 11px;
    }

    .almacen-error-general {
        margin-bottom: 16px;
        padding: 12px 15px;
        border: 1px solid rgba(227, 27, 35, .35);
        border-radius: 9px;
        color: #ff9297;
        background: rgba(227, 27, 35, .08);
        font-size: 12px;
    }

    .almacen-error-general ul {
        margin: 7px 0 0;
        padding-left: 18px;
    }

    .almacen-form-acciones {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        margin-top: 20px;
        padding-top: 17px;
        border-top: 1px solid #2b2d35;
    }

    .almacen-form-boton {
        display: inline-flex;
        min-height: 41px;
        align-items: center;
        justify-content: center;
        padding: 0 15px;
        border: 1px solid #3a3d47;
        border-radius: 8px;
        color: #e1e1e5;
        background: #25262c;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        cursor: pointer;
    }

    .almacen-form-boton.guardar {
        border-color: #e31b23;
        color: #fff;
        background: #c91820;
    }

    @media (max-width: 600px) {
        .almacen-form-header {
            align-items: stretch;
            flex-direction: column;
        }

        .almacen-form-header .almacen-form-boton {
            width: 100%;
        }

        .almacen-form-grid {
            grid-template-columns: 1fr;
        }

        .almacen-campo.completo {
            grid-column: auto;
        }

        .almacen-form-acciones {
            flex-direction: column-reverse;
        }

        .almacen-form-acciones .almacen-form-boton {
            width: 100%;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="almacen-form-page">
    <header class="almacen-form-header">
        <div>
            <span>Administración de inventario</span>
            <h1><?php echo e($editando ? 'Editar almacén' : 'Registrar almacén'); ?></h1>
            <p>
                <?php echo e($editando
                    ? 'Actualiza los datos del almacén seleccionado.'
                    : 'Completa los datos para agregar un almacén al sistema.'); ?>

            </p>
        </div>

        <a href="<?php echo e(route('admin.almacenes.index')); ?>" class="almacen-form-boton">
            ← Volver a almacenes
        </a>
    </header>

    <section class="almacen-form-panel">
        <?php if($errors->any()): ?>
            <div class="almacen-error-general" role="alert">
                <strong>Revisa los datos ingresados:</strong>
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form
            action="<?php echo e($editando
                ? route('admin.almacenes.update', $almacen->id)
                : route('admin.almacenes.store')); ?>"
            method="POST"
            autocomplete="off"
        >
            <?php echo csrf_field(); ?>

            <?php if($editando): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            <div class="almacen-form-grid">
                <div class="almacen-campo">
                    <label for="codigo">Código <em>*</em></label>
                    <input
                        type="text"
                        id="codigo"
                        name="codigo"
                        value="<?php echo e(old('codigo', $almacen->codigo ?? '')); ?>"
                        maxlength="30"
                        required
                        placeholder="Ejemplo: ALM-001"
                    >
                    <?php $__errorArgs = ['codigo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="almacen-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="almacen-campo">
                    <label for="nombre">Nombre del almacén <em>*</em></label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        value="<?php echo e(old('nombre', $almacen->nombre ?? '')); ?>"
                        maxlength="120"
                        required
                        placeholder="Ejemplo: Almacén principal"
                    >
                    <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="almacen-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="almacen-campo completo">
                    <label for="descripcion">Descripción</label>
                    <textarea
                        id="descripcion"
                        name="descripcion"
                        maxlength="255"
                        placeholder="Describe brevemente el uso de este almacén"
                    ><?php echo e(old('descripcion', $almacen->descripcion ?? '')); ?></textarea>
                    <?php $__errorArgs = ['descripcion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="almacen-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="almacen-campo completo">
                    <label for="direccion">Dirección</label>
                    <input
                        type="text"
                        id="direccion"
                        name="direccion"
                        value="<?php echo e(old('direccion', $almacen->direccion ?? '')); ?>"
                        maxlength="255"
                        placeholder="Dirección o referencia del almacén"
                    >
                    <?php $__errorArgs = ['direccion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="almacen-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="almacen-campo">
                    <label for="capacidad_m3">Capacidad en m</label>
                    <input
                        type="number"
                        id="capacidad_m3"
                        name="capacidad_m3"
                        value="<?php echo e(old('capacidad_m3', $almacen->capacidad_m3 ?? '')); ?>"
                        min="0"
                        max="999999999.999"
                        step="0.001"
                        placeholder="Ejemplo: 80"
                    >
                    <span class="almacen-ayuda">Campo opcional. Usa metros cúbicos.</span>
                    <?php $__errorArgs = ['capacidad_m3'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="almacen-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="almacen-campo">
                    <label for="estado">Estado <em>*</em></label>
                    <select id="estado" name="estado" required>
                        <option value="activo" <?php if(old('estado', $almacen->estado ?? 'activo') === 'activo'): echo 'selected'; endif; ?>>
                            Activo
                        </option>
                        <option value="inactivo" <?php if(old('estado', $almacen->estado ?? 'activo') === 'inactivo'): echo 'selected'; endif; ?>>
                            Inactivo
                        </option>
                    </select>
                    <?php $__errorArgs = ['estado'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="almacen-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="almacen-form-acciones">
                <a href="<?php echo e(route('admin.almacenes.index')); ?>" class="almacen-form-boton">
                    Cancelar
                </a>

                <button type="submit" class="almacen-form-boton guardar">
                    <?php echo e($editando ? 'Guardar cambios' : 'Registrar almacén'); ?>

                </button>
            </div>
        </form>
    </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/admin/almacenes/form.blade.php ENDPATH**/ ?>