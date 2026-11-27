<?php
    $usuarioActualSidebar = auth()->user();
    $empleadoActualSidebar = $usuarioActualSidebar?->empleado;

    $nombreUsuarioSidebar = trim(
        trim((string) ($empleadoActualSidebar?->nombres ?? '')) . ' ' .
        trim((string) ($empleadoActualSidebar?->apellidos ?? ''))
    );
    if ($nombreUsuarioSidebar === '') {
        $nombreUsuarioSidebar = trim((string) ($usuarioActualSidebar?->username ?? ''));
    }
    if ($nombreUsuarioSidebar === '') {
        $nombreUsuarioSidebar = 'Administrador';
    }

    $rolUsuarioSidebar = trim((string) ($usuarioActualSidebar?->rol?->nombre ?? ''));
    if ($rolUsuarioSidebar === '') {
        $rolUsuarioSidebar = 'Sin rol asignado';
    }
    $rolMostrarSidebar = mb_convert_case(str_replace('_', ' ', $rolUsuarioSidebar), MB_CASE_TITLE, 'UTF-8');
    $inicialSidebar = mb_strtoupper(mb_substr($nombreUsuarioSidebar, 0, 1, 'UTF-8'), 'UTF-8');

    /* Foto del empleado */
    $fotoSidebar = null;
    $fotoEmpleadoSidebar = trim((string) ($empleadoActualSidebar?->foto ?? ''));
    if ($fotoEmpleadoSidebar !== '') {
        $rutaFotoSidebar = str_replace('\\', '/', $fotoEmpleadoSidebar);
        if (preg_match('~^https?://~i', $rutaFotoSidebar) && filter_var($rutaFotoSidebar, FILTER_VALIDATE_URL)) {
            $fotoSidebar = $rutaFotoSidebar;
        } else {
            $rutaFotoSidebar = ltrim($rutaFotoSidebar, '/');
            if (str_starts_with($rutaFotoSidebar, 'public/')) {
                $rutaFotoSidebar = substr($rutaFotoSidebar, 7);
            }
            if (!str_starts_with($rutaFotoSidebar, 'empleados/') && !str_starts_with($rutaFotoSidebar, 'storage/')) {
                $rutaFotoSidebar = 'empleados/' . $rutaFotoSidebar;
            }
            $fotoSidebar = asset($rutaFotoSidebar);
        }
    }

    /* Alertas sin leer */
    $alertasNoLeidasSidebar = 0;
    if ($usuarioActualSidebar && \Illuminate\Support\Facades\Route::has('admin.alertas.index')) {
        try {
            $alertasNoLeidasSidebar = \Illuminate\Support\Facades\DB::table('alertas as a')
                ->where('a.estado', 'pendiente')
                ->whereNotExists(function ($query) use ($usuarioActualSidebar) {
                    $query->selectRaw('1')
                        ->from('alerta_usuarios as au')
                        ->whereColumn('au.alerta_id', 'a.id')
                        ->where('au.usuario_id', $usuarioActualSidebar->id)
                        ->where('au.leida', 1);
                })
                ->count();
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /* Iconos */
    $iconosSidebar = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'areas' => '<rect x="8" y="3" width="8" height="5" rx="1"/><rect x="2" y="16" width="8" height="5" rx="1"/><rect x="14" y="16" width="8" height="5" rx="1"/><path d="M12 8v4M6 16v-4h12v4"/>',
        'empleados' => '<circle cx="9" cy="7" r="4"/><path d="M2 21v-2a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v2"/><path d="M16 3.2a4 4 0 0 1 0 7.6"/><path d="M22 21v-2a4 4 0 0 0-3-3.9"/>',
        'usuarios' => '<circle cx="10" cy="8" r="4"/><path d="M3 21v-2a7 7 0 0 1 14 0v2"/><path d="M21 7v6M18 10h6"/>',
        'roles' => '<path d="m12 3-8 4v5c0 5 3.4 8 8 9 4.6-1 8-4 8-9V7l-8-4Z"/><path d="m9 12 2 2 4-4"/>',
        'proveedores' => '<path d="M3 7h11v10H3z"/><path d="M14 10h4l3 4v3h-7"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'catalogos' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 15h7M14 19h7"/>',
        'unidades' => '<path d="m3 16 13-13 5 5L8 21l-5-5Z"/><path d="m7 12 2 2m2-6 2 2m2-6 2 2"/>',
        'productos' => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="M3 8v9l9 5 9-5V8"/><path d="M12 13v9M7.5 5.5l9 5"/>',
        'almacenes' => '<path d="M3 21V9l9-6 9 6v12"/><path d="M7 21V11h10v10"/><path d="M7 15h10M7 18h10"/>',
        'inventario' => '<rect x="5" y="4" width="14" height="17" rx="2"/><rect x="9" y="2" width="6" height="4" rx="1"/><path d="m8 11 1 1 2-2M13 11h3"/><path d="m8 16 1 1 2-2M13 16h3"/>',
        'movimientos' => '<path d="M4 7h16m-4-4 4 4-4 4"/><path d="M20 17H4m4-4-4 4 4 4"/>',
        'pesaje' => '<path d="M12 3v17M5 7h14M8 21h8"/><path d="m7 7-3 9h6L7 7Z"/><path d="m17 7-3 9h6l-3-9Z"/>',
        'promociones' => '<path d="M20 13 11 22 2 13V3h10l8 8a1.5 1.5 0 0 1 0 2Z"/><circle cx="7" cy="8" r="1.5"/><path d="m10 16 5-5"/>',
        'cobros' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h3M15 15h2"/>',
        'cajas' => '<path d="M5 10h14l2 11H3l2-11Z"/><rect x="7" y="3" width="10" height="7" rx="1"/><path d="M10 6h4M7 17h10"/>',
        'tareas' => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="m7 8 1 1 2-2M12 8h5"/><path d="m7 13 1 1 2-2M12 13h5M7 18h10"/>',
        'reportes' => '<path d="M4 3v18h17"/><path d="M8 16v-5M13 16V7M18 16v-8"/>',
        'alertas' => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/>',
        'ml' => '<rect x="5" y="5" width="14" height="14" rx="3"/><rect x="9" y="9" width="6" height="6" rx="1"/><path d="M9 1v4M15 1v4M9 19v4M15 19v4"/><path d="M1 9h4M1 15h4M19 9h4M19 15h4"/>',
    ];

    /* Secciones: [etiqueta, ruta, patrones, icono] */
    $seccionesSidebar = [
        'Principal' => [
            ['Dashboard', 'admin.dashboard', ['admin.dashboard'], 'dashboard'],
        ],
        'Personal' => [
            ['Áreas y cargos', 'admin.areas-cargos.index', ['admin.areas-cargos.*', 'admin.areas.*', 'admin.cargos.*'], 'areas'],
            ['Empleados', 'admin.empleados.index', ['admin.empleados.*'], 'empleados'],
            ['Usuarios', 'admin.usuarios.index', ['admin.usuarios.*'], 'usuarios'],
            ['Roles', 'admin.roles.index', ['admin.roles.*'], 'roles'],
        ],
        'Gestión de inventario' => [
            ['Proveedores', 'admin.proveedores.index', ['admin.proveedores.*'], 'proveedores'],
            ['Catálogos de productos', 'admin.catalogos-productos.index', ['admin.catalogos-productos.*'], 'catalogos'],
            ['Unidades de medida', 'admin.unidades-medida.index', ['admin.unidades-medida.*'], 'unidades'],
            ['Productos', 'admin.productos.index', ['admin.productos.*'], 'productos'],
            ['Almacenes', 'admin.almacenes.index', ['admin.almacenes.*'], 'almacenes'],
            ['Inventario', 'admin.inventario.index', ['admin.inventario.*'], 'inventario'],
            ['Movimientos', 'admin.movimientos.index', ['admin.movimientos.*'], 'movimientos'],
        ],
        'Operaciones' => [
            ['Pesaje', 'admin.pesajes.index', ['admin.pesajes.*'], 'pesaje'],
            ['Promociones', 'admin.promociones.index', ['admin.promociones.*'], 'promociones'],
            ['Cobros por cajero', 'admin.ventas.reportes.cobros', ['admin.ventas.reportes.*', 'admin.ventas.pagos'], 'cobros'],
            ['Cajas y turnos', 'admin.cajas.index', ['admin.cajas.*'], 'cajas'],
            ['Tareas', 'admin.tareas.index', ['admin.tareas.*'], 'tareas'],
        ],
        'Análisis' => [
            ['Reportes', 'admin.reportes.index', ['admin.reportes.*'], 'reportes'],
            ['Alertas', 'admin.alertas.index', ['admin.alertas.*'], 'alertas'],
            ['Machine Learning', 'admin.machine-learning.index', ['admin.machine-learning.*'], 'ml'],
        ],
    ];

    $inicioSidebar = \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : url('/');
?>

<style>
    .sidebar{
        --sb-line:rgba(255,255,255,.07);
        --sb-red:#f04353;
        --sb-gold:#f0b95b;
        display:flex;
        flex-direction:column;
        background:
            radial-gradient(320px 220px at 0% 0%,rgba(240,67,83,.16),transparent 70%),
            radial-gradient(260px 200px at 100% 100%,rgba(240,185,91,.07),transparent 70%),
            linear-gradient(180deg,#13141b 0%,#0c0d12 100%) !important;
        border-right:1px solid var(--sb-line) !important;
        font-family:'Inter',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;
    }
    .sidebar *{box-sizing:border-box}

    /* Marca */
    .sidebar .sidebar-header{padding:20px 18px 18px;border-bottom:1px solid var(--sb-line);flex-shrink:0}
    .sidebar .brand{display:flex;align-items:center;gap:13px;text-decoration:none;color:#fff;border-radius:14px}
    .sidebar .brand-logo{
        display:grid;place-items:center;width:46px;height:46px;flex-shrink:0;border-radius:15px;
        background:linear-gradient(135deg,rgba(240,67,83,.28),rgba(240,185,91,.12));
        border:1px solid rgba(240,67,83,.38);
        box-shadow:0 10px 26px -10px rgba(240,67,83,.75),inset 0 1px 0 rgba(255,255,255,.08);
        transition:transform .3s;
    }
    .sidebar .brand:hover .brand-logo{transform:rotate(-6deg) scale(1.05)}
    .sidebar .brand-logo img{width:28px;height:28px;object-fit:contain;display:block}
    .sidebar .brand-info{min-width:0}
    .sidebar .brand-info strong{
        display:block;font-size:18px;font-weight:850;letter-spacing:2px;line-height:1.1;
        background:linear-gradient(90deg,#fff,#ffb3bb);-webkit-background-clip:text;background-clip:text;color:transparent;
    }
    .sidebar .brand-info span{display:block;margin-top:5px;font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#7d8191}

    /* Navegación */
    .sidebar .sidebar-scroll{flex:1;min-height:0;overflow-y:auto;overflow-x:hidden;padding:8px 12px 16px;scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.12) transparent}
    .sidebar .sidebar-scroll::-webkit-scrollbar{width:5px}
    .sidebar .sidebar-scroll::-webkit-scrollbar-thumb{background:rgba(255,255,255,.12);border-radius:10px}
    .sidebar .sidebar-scroll::-webkit-scrollbar-thumb:hover{background:rgba(240,67,83,.5)}

    .sidebar .menu-section{margin-top:6px}
    .sidebar .menu-title{
        display:flex;align-items:center;gap:10px;padding:16px 12px 8px;
        font-size:10px;font-weight:800;letter-spacing:1.9px;text-transform:uppercase;color:#656a7a;
    }
    .sidebar .menu-title:after{content:'';flex:1;height:1px;background:linear-gradient(90deg,var(--sb-line),transparent)}

    .sidebar .menu-item{
        position:relative;display:flex;align-items:center;gap:12px;margin:2px 0;padding:10px 12px;
        border:1px solid transparent;border-radius:13px;text-decoration:none;
        font-size:13px;font-weight:600;line-height:1.3;color:#a9adbb;
        transition:background .22s,color .22s,border-color .22s,transform .22s;
    }
    .sidebar .menu-item svg{width:20px;height:20px;min-width:20px;flex-shrink:0;color:#7d8191;transition:color .22s,transform .22s}
    .sidebar .menu-item > span:first-of-type{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .sidebar .menu-item:hover{background:rgba(255,255,255,.055);color:#fff;transform:translateX(3px)}
    .sidebar .menu-item:hover svg{color:#ff7a87}

    .sidebar .menu-item.active{
        color:#fff;
        background:linear-gradient(90deg,rgba(240,67,83,.24),rgba(240,67,83,.05));
        border-color:rgba(240,67,83,.3);
        box-shadow:0 10px 24px -14px rgba(240,67,83,.8);
    }
    .sidebar .menu-item.active:before{
        content:'';position:absolute;left:-12px;top:50%;width:4px;height:22px;transform:translateY(-50%);
        border-radius:0 6px 6px 0;background:linear-gradient(var(--sb-red),var(--sb-gold));
        box-shadow:0 0 14px rgba(240,67,83,.8);
    }
    .sidebar .menu-item.active svg{color:#ff6f7c}
    .sidebar .menu-item.active:hover{transform:none}

    .sidebar .menu-item:focus-visible,.sidebar .brand:focus-visible{outline:2px solid #ff777d;outline-offset:3px}
    .sidebar .menu-item[aria-disabled="true"]{opacity:.45;cursor:not-allowed}
    .sidebar .menu-item[aria-disabled="true"]:hover{background:transparent;transform:none}

    .sidebar .menu-badge{
        display:inline-flex;align-items:center;justify-content:center;min-width:24px;height:21px;margin-left:auto;padding:0 7px;
        border-radius:999px;color:#fff;font-size:10px;font-weight:800;line-height:1;
        background:linear-gradient(135deg,#f04353,#c92d3d);
        box-shadow:0 6px 14px -4px rgba(240,67,83,.8);
        animation:sbPulse 2.2s infinite;
    }
    @keyframes sbPulse{0%,100%{box-shadow:0 0 0 0 rgba(240,67,83,.5)}50%{box-shadow:0 0 0 6px rgba(240,67,83,0)}}

    /* Usuario */
    .sidebar .sidebar-footer{flex-shrink:0;padding:12px;border-top:1px solid var(--sb-line)}
    .sidebar .sidebar-user{
        display:flex;align-items:center;gap:12px;min-width:0;padding:11px 12px;border-radius:16px;
        background:rgba(255,255,255,.04);border:1px solid var(--sb-line);
    }
    .sidebar .sidebar-avatar{
        position:relative;display:grid;place-items:center;flex-shrink:0;width:42px;height:42px;min-width:42px;
        border:2px solid rgba(240,67,83,.45);border-radius:50%;color:#ff8c97;
        background:rgba(240,67,83,.13);font-size:15px;font-weight:800;
    }
    .sidebar .sidebar-avatar:after{
        content:'';position:absolute;right:-2px;bottom:-2px;width:11px;height:11px;border-radius:50%;
        background:#4fd1a5;border:2px solid #101117;
    }
    .sidebar .sidebar-avatar img{display:block;width:100%;height:100%;object-fit:cover;object-position:center;border-radius:50%}
    .sidebar .sidebar-avatar-fallback{display:grid;place-items:center;width:100%;height:100%}
    .sidebar .sidebar-avatar-fallback[hidden]{display:none !important}
    .sidebar .sidebar-user-info{min-width:0;overflow:hidden}
    .sidebar .sidebar-user-info strong,.sidebar .sidebar-user-info span{display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .sidebar .sidebar-user-info strong{color:#f1f1f6;font-size:12.5px;font-weight:700;line-height:1.4}
    .sidebar .sidebar-user-info span{margin-top:3px;color:#8b90a0;font-size:10.5px;font-weight:600;line-height:1.4}
</style>

<aside class="sidebar" id="sidebar" aria-label="Menú administrativo">

    <div class="sidebar-header">
        <a href="<?php echo e($inicioSidebar); ?>" class="brand">
            <div class="brand-logo">
                <img src="<?php echo e(asset('img/logo.png')); ?>" alt="Logo NANOS">
            </div>
            <div class="brand-info">
                <strong>NANOS</strong>
                <span>Administración</span>
            </div>
        </a>
    </div>

    <nav class="sidebar-scroll" aria-label="Secciones del sistema">
        <?php $__currentLoopData = $seccionesSidebar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tituloSidebar => $opcionesSidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $opcionesVisiblesSidebar = array_filter(
                    $opcionesSidebar,
                    static fn (array $opcion): bool => $opcion[1] === null || \Illuminate\Support\Facades\Route::has($opcion[1])
                );
            ?>

            <?php if(count($opcionesVisiblesSidebar) > 0): ?>
                <div class="menu-section">
                    <div class="menu-title"><?php echo e($tituloSidebar); ?></div>

                    <?php $__currentLoopData = $opcionesVisiblesSidebar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opcionSidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            [$etiquetaSidebar, $rutaSidebar, $patronesSidebar, $iconoSidebar] = $opcionSidebar;
                            $activoSidebar = $rutaSidebar !== null && request()->routeIs(...$patronesSidebar);
                            $esAlertaSidebar = $rutaSidebar === 'admin.alertas.index';
                            $descripcionSidebar = $etiquetaSidebar;
                            if ($esAlertaSidebar && $alertasNoLeidasSidebar > 0) {
                                $descripcionSidebar .= ', ' . $alertasNoLeidasSidebar . ' sin leer';
                            }
                        ?>

                        <?php if($rutaSidebar !== null): ?>
                            <a href="<?php echo e(route($rutaSidebar)); ?>"
                               class="menu-item <?php echo e($activoSidebar ? 'active' : ''); ?>"
                               aria-label="<?php echo e($descripcionSidebar); ?>"
                               <?php if($activoSidebar): ?> aria-current="page" <?php endif; ?>>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <?php echo $iconosSidebar[$iconoSidebar]; ?>

                                </svg>
                                <span><?php echo e($etiquetaSidebar); ?></span>
                                <?php if($esAlertaSidebar && $alertasNoLeidasSidebar > 0): ?>
                                    <span class="menu-badge" aria-hidden="true"><?php echo e($alertasNoLeidasSidebar > 99 ? '99+' : $alertasNoLeidasSidebar); ?></span>
                                <?php endif; ?>
                            </a>
                        <?php else: ?>
                            <span class="menu-item" aria-disabled="true" title="Módulo pendiente de habilitar">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <?php echo $iconosSidebar[$iconoSidebar]; ?>

                                </svg>
                                <span><?php echo e($etiquetaSidebar); ?></span>
                            </span>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar">
                <?php if($fotoSidebar): ?>
                    <img src="<?php echo e($fotoSidebar); ?>" alt="Foto de <?php echo e($nombreUsuarioSidebar); ?>" decoding="async"
                         onerror="this.onerror=null;this.style.display='none';if(this.nextElementSibling){this.nextElementSibling.hidden=false;}">
                <?php endif; ?>
                <span class="sidebar-avatar-fallback" aria-hidden="true" <?php if($fotoSidebar): ?> hidden <?php endif; ?>><?php echo e($inicialSidebar); ?></span>
            </div>
            <div class="sidebar-user-info">
                <strong title="<?php echo e($nombreUsuarioSidebar); ?>"><?php echo e($nombreUsuarioSidebar); ?></strong>
                <span title="<?php echo e($rolMostrarSidebar); ?>"><?php echo e($rolMostrarSidebar); ?></span>
            </div>
        </div>
    </div>
</aside><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/admin/components/sidebar.blade.php ENDPATH**/ ?>