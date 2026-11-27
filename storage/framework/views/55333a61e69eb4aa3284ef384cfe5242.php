

<?php $__env->startSection('title', 'Usuarios'); ?>

<?php $__env->startSection('content'); ?>

<style>
    /* =========================================================
       FOTO DEL EMPLEADO EN USUARIOS
    ========================================================= */

    .employee-cell {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 210px;
    }

    .employee-avatar {
        width: 46px;
        height: 46px;
        min-width: 46px;

        display: flex;
        align-items: center;
        justify-content: center;

        overflow: hidden;

        border-radius: 50%;
        border: 2px solid rgba(227, 27, 35, .35);

        background: rgba(227, 27, 35, .10);
        color: #ff555b;

        font-size: 15px;
        font-weight: 800;

        box-shadow: 0 0 0 3px rgba(227, 27, 35, .05);
    }

    .employee-avatar img {
        width: 100%;
        height: 100%;

        display: block;

        object-fit: cover;
        object-position: center;

        border-radius: 50%;
    }

    .employee-name {
        min-width: 0;
    }

    .employee-name strong {
        display: block;

        color: #eeeeee;

        font-size: 12px;
        font-weight: 700;

        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .employee-name span {
        display: block;

        margin-top: 4px;

        color: #777d85;

        font-size: 10px;
        font-weight: 600;
    }

    .current-account-label {
        margin-top: 4px;

        color: #e31b23;

        font-size: 9px;
        font-weight: 800;

        text-transform: uppercase;
        letter-spacing: .4px;
    }

    @media (max-width: 768px) {
        .employee-avatar {
            width: 40px;
            height: 40px;
            min-width: 40px;
        }

        .employee-cell {
            min-width: 180px;
        }
    }
</style>




<div class="page-header">

    <div class="page-title">

        <span class="eyebrow">
            Administración
        </span>

        <h1>
            Usuarios
        </h1>

        <p>
            Gestiona las cuentas de acceso del personal de
            Minisúper NANOS.
        </p>

    </div>


    <a
        href="<?php echo e(route('admin.usuarios.create')); ?>"
        class="btn-primary"
    >
        + Nuevo usuario
    </a>

</div>




<?php if(session('success')): ?>

    <div class="success-message">
        <?php echo e(session('success')); ?>

    </div>

<?php endif; ?>


<?php if(session('error')): ?>

    <div class="error-message">
        <?php echo e(session('error')); ?>

    </div>

<?php endif; ?>




<div class="stats-grid">

    <div class="stat-card">

        <div class="stat-label">
            Total de usuarios
        </div>

        <div class="stat-value">
            <?php echo e($totalUsuarios); ?>

        </div>

        <div class="stat-description">
            Cuentas registradas
        </div>

    </div>


    <div class="stat-card">

        <div class="stat-label">
            Usuarios activos
        </div>

        <div class="stat-value">
            <?php echo e($usuariosActivos); ?>

        </div>

        <div class="stat-description">
            Con acceso al sistema
        </div>

    </div>


    <div class="stat-card">

        <div class="stat-label">
            Usuarios inactivos
        </div>

        <div class="stat-value">
            <?php echo e($usuariosInactivos); ?>

        </div>

        <div class="stat-description">
            Sin acceso al sistema
        </div>

    </div>

</div>




<div class="crud-toolbar">

    <form
        method="GET"
        action="<?php echo e(route('admin.usuarios.index')); ?>"
        class="search-form"
    >

        <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
        >
            <circle
                cx="11"
                cy="11"
                r="8"
            />

            <path
                d="m21 21-4.35-4.35"
            />
        </svg>


        <input
            type="text"
            name="buscar"
            value="<?php echo e($buscar); ?>"
            class="search-input"
            placeholder="Buscar por empleado, usuario, correo o rol..."
        >

    </form>

</div>




<div class="table-panel">

    <div class="table-responsive">

        <table class="admin-table">

            <thead>

                <tr>

                    <th>
                        Empleado
                    </th>

                    <th>
                        Usuario
                    </th>

                    <th>
                        Rol
                    </th>

                    <th>
                        Correo
                    </th>

                    <th>
                        Estado
                    </th>

                    <th>
                        Último acceso
                    </th>

                    <th>
                        Acciones
                    </th>

                </tr>

            </thead>


            <tbody>

            <?php $__empty_1 = true; $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usuario): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <?php

                    /*
                    |--------------------------------------------------------------------------
                    | EMPLEADO RELACIONADO
                    |--------------------------------------------------------------------------
                    */

                    $empleado = $usuario->empleado;


                    /*
                    |--------------------------------------------------------------------------
                    | NOMBRE COMPLETO
                    |--------------------------------------------------------------------------
                    */

                    $nombreCompleto = $empleado
                        ? trim(
                            $empleado->nombres
                            . ' '
                            . $empleado->apellidos
                        )
                        : 'Empleado no disponible';


                    /*
                    |--------------------------------------------------------------------------
                    | INICIAL
                    |--------------------------------------------------------------------------
                    */

                    $nombreParaInicial = $empleado?->nombres
                        ?? $usuario->username;

                    $inicial = mb_strtoupper(
                        mb_substr(
                            $nombreParaInicial,
                            0,
                            1
                        )
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | FOTO
                    |--------------------------------------------------------------------------
                    */

                    $fotoEmpleado = null;

                    if (
                        $empleado
                        && !empty($empleado->foto)
                    ) {

                        $fotoEmpleado =
                            asset(
                                'storage/'
                                . ltrim(
                                    $empleado->foto,
                                    '/'
                                )
                            );
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | USUARIO ACTUAL
                    |--------------------------------------------------------------------------
                    */

                    $esUsuarioActual =
                        auth()->id()
                        === $usuario->id;

                ?>


                <tr>

                    

                    <td>

                        <div class="employee-cell">

                            <div class="employee-avatar">

                                <?php if($fotoEmpleado): ?>

                                    <img
                                        src="<?php echo e($fotoEmpleado); ?>"
                                        alt="Foto de <?php echo e($nombreCompleto); ?>"
                                        loading="lazy"

                                        onerror="
                                            this.style.display='none';
                                            this.nextElementSibling.style.display='flex';
                                        "
                                    >

                                    <span
                                        style="
                                            display:none;
                                            width:100%;
                                            height:100%;
                                            align-items:center;
                                            justify-content:center;
                                        "
                                    >
                                        <?php echo e($inicial); ?>

                                    </span>

                                <?php else: ?>

                                    <span>
                                        <?php echo e($inicial); ?>

                                    </span>

                                <?php endif; ?>

                            </div>


                            <div class="employee-name">

                                <strong>
                                    <?php echo e($nombreCompleto); ?>

                                </strong>

                                <span>
                                    <?php echo e($empleado?->codigo_empleado
                                        ?? 'Sin empleado'); ?>

                                </span>

                            </div>

                        </div>

                    </td>


                    

                    <td>

                        <strong style="color:#eee;">
                            <?php echo e($usuario->username); ?>

                        </strong>


                        <?php if($esUsuarioActual): ?>

                            <div class="current-account-label">
                                TU CUENTA
                            </div>

                        <?php endif; ?>

                    </td>


                    

                    <td>

                        <?php echo e(ucfirst(
                                str_replace(
                                    '_',
                                    ' ',
                                    $usuario->rol?->nombre
                                    ?? 'Sin rol'
                                )
                            )); ?>


                    </td>


                    

                    <td>

                        <?php echo e($usuario->email
                            ?: '—'); ?>


                    </td>


                    

                    <td>

                        <span
                            class="
                                status-badge
                                <?php echo e($usuario->estado === 'activo'
                                    ? 'status-active'
                                    : 'status-inactive'); ?>

                            "
                        >

                            <?php echo e(ucfirst($usuario->estado)); ?>


                        </span>

                    </td>


                    

                    <td>

                        <?php if($usuario->ultimo_login): ?>

                            <?php echo e($usuario
                                    ->ultimo_login
                                    ->format('d/m/Y H:i')); ?>


                        <?php else: ?>

                            Nunca

                        <?php endif; ?>

                    </td>


                    

                    <td>

                        <div class="actions">


                            

                            <a
                                href="<?php echo e(route(
                                        'admin.usuarios.show',
                                        $usuario
                                    )); ?>"
                                class="action-btn"
                                title="Ver usuario"
                            >
                                👁
                            </a>


                            

                            <a
                                href="<?php echo e(route(
                                        'admin.usuarios.edit',
                                        $usuario
                                    )); ?>"
                                class="action-btn edit"
                                title="Editar usuario"
                            >
                                ✎
                            </a>


                            

                            <?php if(!$esUsuarioActual): ?>

                                <form
                                    method="POST"
                                    action="<?php echo e(route(
                                            'admin.usuarios.estado',
                                            $usuario
                                        )); ?>"
                                    onsubmit="
                                        return confirm(
                                            '<?php echo e($usuario->estado === 'activo'
                                                ? '¿Deseas desactivar este usuario?'
                                                : '¿Deseas activar este usuario?'); ?>'
                                        );
                                    "
                                >

                                    <?php echo csrf_field(); ?>

                                    <?php echo method_field('PATCH'); ?>


                                    <button
                                        type="submit"
                                        class="action-btn"
                                        title="<?php echo e($usuario->estado === 'activo'
                                            ? 'Desactivar'
                                            : 'Activar'); ?>"
                                    >

                                        <?php echo e($usuario->estado === 'activo'
                                            ? '⊘'
                                            : '✓'); ?>


                                    </button>

                                </form>

                            <?php endif; ?>

                        </div>

                    </td>

                </tr>


            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <tr>

                    <td colspan="7">

                        <div class="empty-state">

                            <h3>
                                No se encontraron usuarios
                            </h3>

                            <p>
                                Todavía no existen cuentas que
                                coincidan con la búsqueda.
                            </p>

                        </div>

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>




<?php if($usuarios->hasPages()): ?>

    <div style="margin-top:20px;">

        <?php echo e($usuarios->links()); ?>


    </div>

<?php endif; ?>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/admin/usuarios/index.blade.php ENDPATH**/ ?>