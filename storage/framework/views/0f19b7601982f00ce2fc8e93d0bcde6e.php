

<?php $__env->startSection('title', 'Editar producto'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .producto-editar-acciones {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .producto-editar-mensaje {
        margin-bottom: 16px;
        padding: 12px 16px;
        border: 1px solid;
        border-radius: 8px;
        font-size: 13px;
        line-height: 1.5;
    }

    .producto-editar-mensaje.exito {
        border-color: rgba(56, 212, 120, .35);
        color: #8ee5ad;
        background: rgba(56, 212, 120, .08);
    }

    .producto-editar-mensaje.error {
        border-color: rgba(227, 27, 35, .35);
        color: #ff9297;
        background: rgba(227, 27, 35, .08);
    }

    .producto-editar-mensaje ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    @media (max-width: 640px) {
        .producto-editar-acciones {
            width: 100%;
        }

        .producto-editar-acciones .btn-secondary {
            flex: 1;
            text-align: center;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <div class="page-title">
            <span class="eyebrow">
                <?php echo e($producto->codigo_interno ?? 'Producto sin código'); ?>

            </span>

            <h1>Editar producto</h1>

            <p>
                Actualiza la información de
                <strong><?php echo e($producto->nombre); ?></strong>.
            </p>
        </div>

        <div class="producto-editar-acciones">
            <a
                href="<?php echo e(route('admin.productos.index')); ?>"
                class="btn-secondary"
            >
                ← Productos
            </a>

            <a
                href="<?php echo e(route('admin.productos.show', $producto)); ?>"
                class="btn-secondary"
            >
                Ver producto
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="producto-editar-mensaje exito" role="status">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="producto-editar-mensaje error" role="alert">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="producto-editar-mensaje error" role="alert">
            <strong>Revisa los siguientes campos:</strong>

            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form
        action="<?php echo e(route('admin.productos.update', $producto)); ?>"
        method="POST"
        enctype="multipart/form-data"
        autocomplete="off"
    >
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <?php echo $__env->make('admin.productos._form', [
            'producto' => $producto,
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/admin/productos/edit.blade.php ENDPATH**/ ?>