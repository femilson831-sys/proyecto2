

<?php $__env->startSection('title', 'Registrar proveedor'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div class="page-title">
        <span class="eyebrow">Compras e inventario</span>
        <h1>Registrar proveedor</h1>
        <p>Completa los datos del proveedor y agrega sus contactos.</p>
    </div>

    <a href="<?php echo e(route('admin.proveedores.index')); ?>" class="btn-secondary">
        ← Volver
    </a>
</div>

<form method="POST" action="<?php echo e(route('admin.proveedores.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php echo $__env->make('admin.proveedores._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/admin/proveedores/create.blade.php ENDPATH**/ ?>