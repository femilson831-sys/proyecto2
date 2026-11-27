

<?php $__env->startSection('title', 'Editar empleado'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-header">

    <div class="page-title">

        <span class="eyebrow">
            Personal
        </span>

        <h1>Editar empleado</h1>

        <p>
            Actualiza la información de
            <?php echo e($empleado->nombres); ?>

            <?php echo e($empleado->apellidos); ?>.
        </p>

    </div>

</div>


<?php if($errors->any()): ?>

    <div class="error-message">

        <strong>
            Revisa la información ingresada.
        </strong>

        <ul>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

    </div>

<?php endif; ?>


<form
    method="POST"
    action="<?php echo e(route('admin.empleados.update', $empleado)); ?>"
    class="form-panel-admin"
>

    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <?php echo $__env->make('admin.empleados._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <div class="form-actions">

        <a
            href="<?php echo e(route('admin.empleados.index')); ?>"
            class="btn-secondary"
        >
            Cancelar
        </a>

        <button
            type="submit"
            class="btn-primary"
        >
            Guardar cambios
        </button>

    </div>

</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/admin/empleados/edit.blade.php ENDPATH**/ ?>