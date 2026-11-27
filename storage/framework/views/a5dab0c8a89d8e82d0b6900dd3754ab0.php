<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Personal de Pesaje'); ?> | NANOS</title>

    <style>
        :root {
            --rojo: #e11d2e;
            --rojo-oscuro: #a70d1e;
            --rojo-claro: #ff4555;

            --negro: #090a0c;
            --sidebar: #101115;
            --panel: #17191f;
            --panel-2: #1e2028;

            --borde: #30323c;
            --texto: #f4f4f6;
            --secundario: #a5a7b2;

            --verde: #22c55e;
            --radio: 14px;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            min-height: 100%;
        }

        body {
            background: var(--negro);
            color: var(--texto);
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input, select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        :focus-visible {
            outline: 2px solid var(--rojo-claro);
            outline-offset: 3px;
        }

        /* ESTRUCTURA PRINCIPAL */

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 260px;
            min-width: 260px;
            background: var(--sidebar);
            border-right: 1px solid var(--borde);

            display: flex;
            flex-direction: column;

            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;

            z-index: 100;
            transition: transform .25s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 27px 22px;
            border-bottom: 1px solid var(--borde);
        }

        .brand-icon {
            width: 44px;
            height: 44px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 12px;
            background: linear-gradient(
                135deg,
                var(--rojo),
                var(--rojo-oscuro)
            );

            overflow: hidden;
            flex-shrink: 0;
        }

        .brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 5px;
            display: block;
        }

        .brand-title {
            font-size: 22px;
            font-weight: 850;
            letter-spacing: 1px;
        }

        .brand-subtitle {
            font-size: 10px;
            color: var(--secundario);
            letter-spacing: 1.5px;
            margin-top: 4px;
        }

        .menu-section {
            padding: 25px 14px;
            flex: 1;
            overflow-y: auto;
        }

        .menu-label {
            padding: 0 12px;
            margin-bottom: 14px;
            font-size: 10px;
            font-weight: 750;
            letter-spacing: 1.5px;
            color: #727580;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 13px;

            padding: 13px 15px;
            color: var(--secundario);

            border-radius: 10px;
            border: 1px solid transparent;

            font-size: 13px;
            font-weight: 600;

            transition: .2s ease;
        }

        .menu-link:hover {
            background: var(--panel-2);
            color: white;
        }

        .menu-link.active {
            color: white;
            background: linear-gradient(
                100deg,
                var(--rojo),
                var(--rojo-oscuro)
            );

            box-shadow: 0 6px 20px rgba(225,29,46,.19);
        }

        .menu-icon {
            width: 23px;
            font-size: 19px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 20px 16px;
            border-top: 1px solid var(--borde);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            flex-shrink: 0;

            display: flex;
            justify-content: center;
            align-items: center;

            background: #34343d;
            border: 1px solid #555761;
            overflow: hidden;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-avatar span {
            font-weight: 800;
            color: white;
            font-size: 18px;
        }

        .user-information {
            min-width: 0;
        }

        .user-information strong {
            display: block;
            font-size: 12px;
            color: white;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .user-information small {
            display: block;
            margin-top: 4px;
            color: var(--secundario);
            font-size: 11px;
        }

        .logout-button {
            width: 100%;
            padding: 12px;

            background: #282a32;
            border: 1px solid var(--borde);
            border-radius: 10px;

            color: #e7e7eb;
            font-weight: 700;

            transition: .2s;
        }

        .logout-button:hover {
            background: var(--rojo);
            border-color: var(--rojo);
            color: white;
        }

        /* CONTENIDO */

        .main-area {
            margin-left: 260px;
            width: calc(100% - 260px);
            min-height: 100vh;
            min-width: 0;
        }

        .topbar {
            height: 76px;
            padding: 0 32px;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;

            background: #101115;
            border-bottom: 1px solid var(--borde);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
        }

        .topbar-title {
            color: var(--secundario);
            font-size: 13px;
        }

        .topbar-title strong {
            color: white;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .session-status {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            padding: 9px 13px;
            background: rgba(34,197,94,.08);
            color: #6ee7a0;

            border: 1px solid rgba(34,197,94,.25);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--verde);
        }

        .date-text {
            font-size: 12px;
            color: var(--secundario);
        }

        .content {
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px 32px 50px;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-size: 29px;
            line-height: 1.2;
            letter-spacing: -.6px;
            margin: 0 0 9px;
            color: white;
        }

        .page-header p {
            margin: 0;
            color: var(--secundario);
            font-size: 13px;
        }

        /* COMPONENTES */

        .panel,
        article.card {
            background: var(--panel);
            border: 1px solid var(--borde);
            border-radius: var(--radio);

            padding: 24px;
            margin-bottom: 20px;
        }

        .panel-title {
            font-size: 17px;
            font-weight: 750;
            margin: 0 0 16px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(205px, 1fr)
            );
            gap: 17px;
        }

        .cards article {
            margin: 0;
        }

        .cards h2 {
            font-size: 30px;
            margin: 12px 0 0;
            color: white;
        }

        small {
            color: var(--secundario);
        }

        .btn,
        button.btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            padding: 12px 18px;
            border: none;
            border-radius: 10px;

            background: var(--rojo);
            color: white;

            font-weight: 700;
            font-size: 13px;
            cursor: pointer;

            transition: .2s;
        }

        .btn:hover {
            background: var(--rojo-claro);
        }

        .btn.secondary {
            background: #31333d;
        }

        .btn.secondary:hover {
            background: #424550;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #d3d4dc;
            font-size: 12px;
            font-weight: 700;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px 14px;

            background: #111217;
            border: 1px solid #383b45;
            border-radius: 10px;

            color: white;
            outline: none;

            transition: .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--rojo);
            box-shadow: 0 0 0 3px rgba(225,29,46,.13);
        }

        input::placeholder,
        textarea::placeholder {
            color: #747782;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 14px;
            color: #9699a4;

            font-size: 11px;
            text-transform: uppercase;

            background: #1c1e25;
        }

        td {
            padding: 15px 14px;
            border-top: 1px solid var(--borde);
            color: #d7d8e0;
        }

        tbody tr:hover {
            background: rgba(255,255,255,.025);
        }

        .alert {
            padding: 15px 18px;
            border-radius: 11px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-error,
        .error {
            background: rgba(225,29,46,.12);
            border: 1px solid rgba(225,29,46,.32);
            color: #ffacb4;
        }

        .alert-success {
            background: rgba(34,197,94,.09);
            border: 1px solid rgba(34,197,94,.27);
            color: #86efac;
        }

        /* RESPONSIVE */

        .mobile-button {
            display: none;
            background: #252730;
            border: 1px solid var(--borde);
            color: white;

            width: 40px;
            height: 40px;
            border-radius: 10px;
        }

        .overlay {
            display: none;
        }

        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-area {
                margin-left: 0;
                width: 100%;
            }

            .mobile-button {
                display: block;
            }

            .overlay.visible {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.7);
                z-index: 90;
            }

            .topbar {
                padding: 0 18px;
            }

            .content {
                padding: 25px 18px;
            }
        }

        @media (max-width: 600px) {
            .topbar {
                height: 65px;
            }

            .date-text {
                display: none;
            }

            .content {
                padding: 19px 13px;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .panel {
                padding: 17px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

<?php
    $usuario = auth()->user();

    $nombreUsuario = $usuario->nombre
        ?? $usuario->username
        ?? 'Personal de pesaje';

    $inicial = mb_strtoupper(
        mb_substr($nombreUsuario, 0, 1)
    );

    /*
     * La foto del empleado debe estar en public/empleados/
     * Ej: public/empleados/juan.jpg
     *
     * Valores aceptados en la BD (columna "foto"):
     *   - "juan.jpg"
     *   - "empleados/juan.jpg"
     *   - "/empleados/juan.jpg"
     *   - "public/empleados/juan.jpg"
     *   - "empleados\juan.jpg"  (Windows)
     */
    $fotoEmpleado = $usuario->foto ?? null;

    $urlFoto = null;

    if (is_string($fotoEmpleado) && trim($fotoEmpleado) !== '') {
        // Normaliza separadores Windows -> Unix
        $fotoNormalizada = str_replace('\\', '/', trim($fotoEmpleado));

        // Quita prefijos comunes que puedan venir en la BD
        $fotoNormalizada = preg_replace(
            '#^(public/|storage/|/)#i',
            '',
            $fotoNormalizada
        );

        // Si ya incluye 'empleados/', lo respetamos.
        // Si es solo el nombre del archivo, lo prefijamos.
        if (str_starts_with($fotoNormalizada, 'empleados/')) {
            $rutaPublica = $fotoNormalizada;
        } else {
            // Solo el nombre del archivo (sin subcarpetas ni '..')
            $rutaPublica = 'empleados/' . basename($fotoNormalizada);
        }

        // Verifica que el archivo exista físicamente en public/
        if (is_file(public_path($rutaPublica))) {
            $urlFoto = asset($rutaPublica);
        }
    }
?>

<div class="overlay" id="overlay"></div>

<div class="app">

    <!-- MENÚ LATERAL -->
    <aside class="sidebar" id="sidebar">

        <a class="brand" href="<?php echo e(route('pesaje.dashboard')); ?>">
            <span class="brand-icon">
                <?php if(is_file(public_path('img/logo.png'))): ?>
                    <img src="<?php echo e(asset('img/logo.png')); ?>" alt="Logo NANOS">
                <?php else: ?>
                    <strong style="font-size:23px;color:white">N</strong>
                <?php endif; ?>
            </span>

            <span>
                <span class="brand-title">NANOS</span>
                <span class="brand-subtitle" style="display:block">
                    PERSONAL DE PESAJE
                </span>
            </span>
        </a>

        <div class="menu-section">

            <div class="menu-label">
                MENÚ PRINCIPAL
            </div>

            <nav class="menu" aria-label="Menú principal">

                <a
                    href="<?php echo e(route('pesaje.dashboard')); ?>"
                    class="menu-link <?php echo e(request()->routeIs('pesaje.dashboard') ? 'active' : ''); ?>"
                >
                    <span class="menu-icon">▦</span>
                    Dashboard
                </a>

                <a
                    href="<?php echo e(route('pesaje.create')); ?>"
                    class="menu-link <?php echo e(request()->routeIs('pesaje.create') ? 'active' : ''); ?>"
                >
                    <span class="menu-icon">⚖</span>
                    Crear pesaje
                </a>

                <a
                    href="<?php echo e(route('pesaje.index')); ?>"
                    class="menu-link <?php echo e(request()->routeIs('pesaje.index', 'pesaje.etiqueta') ? 'active' : ''); ?>"
                >
                    <span class="menu-icon">▤</span>
                    Historial de pesajes
                </a>

            </nav>

        </div>

        <!-- PERFIL -->
        <div class="sidebar-footer">

            <div class="user-card">

                <div class="user-avatar">
                    <?php if($urlFoto): ?>
                        <img
                            src="<?php echo e($urlFoto); ?>"
                            alt="Foto del trabajador"
                        >
                    <?php else: ?>
                        <span><?php echo e($inicial); ?></span>
                    <?php endif; ?>
                </div>

                <div class="user-information">
                    <strong><?php echo e($nombreUsuario); ?></strong>
                    <small>Personal de pesaje</small>
                </div>

            </div>

            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>

                <button class="logout-button" type="submit">
                    ↪ Cerrar sesión
                </button>
            </form>

        </div>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="main-area">

        <header class="topbar">

            <div class="topbar-left">

                <button
                    id="menuButton"
                    class="mobile-button"
                    type="button"
                    aria-label="Abrir menú"
                >
                    ☰
                </button>

                <div class="topbar-title">
                    NANOS /
                    <strong>
                        <?php echo $__env->yieldContent('breadcrumb', 'Panel de pesaje'); ?>
                    </strong>
                </div>

            </div>

            <div class="topbar-right">

                <span class="date-text">
                    <?php echo e(now()->locale('es')->translatedFormat('d M Y')); ?>

                </span>

                <span class="session-status">
                    <span class="status-dot"></span>
                    Sesión activa
                </span>

            </div>

        </header>

        <main class="content">

            <?php if(session('success')): ?>
                <div class="alert alert-success" role="status">
                    ✓ <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-error" role="alert">
                    <strong>Revisa los siguientes errores:</strong>

                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (! empty(trim($__env->yieldContent('page_title')))): ?>
                <section class="page-header">
                    <h1><?php echo $__env->yieldContent('page_title'); ?></h1>

                    <?php if (! empty(trim($__env->yieldContent('page_description')))): ?>
                        <p><?php echo $__env->yieldContent('page_description'); ?></p>
                    <?php endif; ?>
                </section>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>

        </main>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const menuButton = document.getElementById('menuButton');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        function cerrarMenu() {
            sidebar.classList.remove('open');
            overlay.classList.remove('visible');
        }

        menuButton?.addEventListener('click', function () {
            const abierto = sidebar.classList.toggle('open');

            overlay.classList.toggle('visible', abierto);
        });

        overlay?.addEventListener('click', cerrarMenu);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                cerrarMenu();
            }
        });

    });
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>

</body>
</html><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/pesaje/layout.blade.php ENDPATH**/ ?>