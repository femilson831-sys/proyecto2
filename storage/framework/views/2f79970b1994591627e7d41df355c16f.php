<?php
    $usuarioNav = auth()->user();
    $empleadoNav = $usuarioNav?->empleado;

    $nombreNav = trim((string) ($empleadoNav?->nombres ?? ''));
    $apellidoNav = trim((string) ($empleadoNav?->apellidos ?? ''));
    if ($nombreNav === '') {
        $nombreNav = trim((string) ($usuarioNav?->username ?? ''));
        if ($nombreNav === '') {
            $nombreNav = 'Administrador';
        }
    }
    $nombreCompletoNav = trim($nombreNav . ' ' . $apellidoNav);
    $inicialNav = mb_strtoupper(mb_substr($nombreNav, 0, 1, 'UTF-8'), 'UTF-8');

    /* Foto (misma lógica robusta del sidebar) */
    $fotoNav = null;
    $fotoRawNav = trim((string) ($empleadoNav?->foto ?? ''));
    if ($fotoRawNav !== '') {
        $rutaFotoNav = str_replace('\\', '/', $fotoRawNav);
        if (preg_match('~^https?://~i', $rutaFotoNav) && filter_var($rutaFotoNav, FILTER_VALIDATE_URL)) {
            $fotoNav = $rutaFotoNav;
        } else {
            $rutaFotoNav = ltrim($rutaFotoNav, '/');
            if (str_starts_with($rutaFotoNav, 'public/')) {
                $rutaFotoNav = substr($rutaFotoNav, 7);
            }
            if (!str_starts_with($rutaFotoNav, 'empleados/') && !str_starts_with($rutaFotoNav, 'storage/')) {
                $rutaFotoNav = 'empleados/' . $rutaFotoNav;
            }
            $fotoNav = asset($rutaFotoNav);
        }
    }

    $rolNombreNav = trim((string) ($usuarioNav?->rol?->nombre ?? ''));
    if ($rolNombreNav === '') {
        $rolNombreNav = 'Sin rol asignado';
    }
    $rolNav = mb_convert_case(str_replace('_', ' ', $rolNombreNav), MB_CASE_TITLE, 'UTF-8');

    /* Alertas sin leer */
    $alertasNoLeidasNavbar = 0;
    if ($usuarioNav && \Illuminate\Support\Facades\Route::has('admin.alertas.index')) {
        try {
            $alertasNoLeidasNavbar = \Illuminate\Support\Facades\DB::table('alertas as a')
                ->where('a.estado', 'pendiente')
                ->whereNotExists(function ($query) use ($usuarioNav) {
                    $query->selectRaw('1')
                        ->from('alerta_usuarios as au')
                        ->whereColumn('au.alerta_id', 'a.id')
                        ->where('au.usuario_id', $usuarioNav->id)
                        ->where('au.leida', 1);
                })
                ->count();
        } catch (\Throwable $e) {
            report($e);
        }
    }

    $urlAlertasNavbar = \Illuminate\Support\Facades\Route::has('admin.alertas.index')
        ? route('admin.alertas.index')
        : url('/admin/alertas');

    $fechaNav = now()->translatedFormat('D, d M Y');
?>

<style>
    .navbar{
        --nb-line:rgba(255,255,255,.08);
        display:flex;align-items:center;justify-content:space-between;gap:16px;
        min-height:72px;padding:0 26px;
        background:
            radial-gradient(500px 120px at 100% 0%,rgba(240,67,83,.12),transparent 70%),
            rgba(13,14,19,.78) !important;
        -webkit-backdrop-filter:blur(16px);backdrop-filter:blur(16px);
        border-bottom:1px solid var(--nb-line) !important;
        font-family:'Inter',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;
    }
    .navbar *{box-sizing:border-box}
    .navbar .navbar-left,.navbar .navbar-right{display:flex;align-items:center;gap:14px;min-width:0}

    /* Botones circulares / cuadrados */
    .navbar .menu-toggle,.navbar .nav-button,.navbar .logout-button{
        position:relative;display:inline-grid;place-items:center;width:42px;height:42px;padding:0;flex-shrink:0;
        border:1px solid var(--nb-line);border-radius:13px;cursor:pointer;
        color:#c4c7d3;background:rgba(255,255,255,.045);
        transition:background .2s,color .2s,border-color .2s,transform .2s,box-shadow .2s;
    }
    .navbar .menu-toggle svg,.navbar .nav-button svg,.navbar .logout-button svg{width:20px;height:20px;display:block}
    .navbar .menu-toggle:hover,.navbar .nav-button:hover{
        color:#fff;border-color:rgba(240,67,83,.45);background:rgba(240,67,83,.12);
        transform:translateY(-2px);box-shadow:0 10px 22px -12px rgba(240,67,83,.9);
    }
    .navbar .logout-button:hover{
        color:#fff;border-color:transparent;background:linear-gradient(135deg,#f04353,#c92d3d);
        transform:translateY(-2px);box-shadow:0 10px 22px -10px rgba(240,67,83,.95);
    }
    .navbar .menu-toggle:focus-visible,.navbar .nav-button:focus-visible,.navbar .logout-button:focus-visible{outline:2px solid #ff777d;outline-offset:3px}

    /* Título */
    .navbar .navbar-title{display:flex;flex-direction:column;gap:3px;min-width:0}
    .navbar .navbar-title strong{
        font-size:16px;font-weight:800;letter-spacing:-.3px;line-height:1.2;white-space:nowrap;
        background:linear-gradient(90deg,#fff,#ffc2c8);-webkit-background-clip:text;background-clip:text;color:transparent;
    }
    .navbar .navbar-title span{
        display:inline-flex;align-items:center;gap:7px;font-size:11px;font-weight:600;color:#8b90a0;white-space:nowrap;
    }
    .navbar .navbar-title span:before{
        content:'';width:7px;height:7px;border-radius:50%;background:#4fd1a5;
        box-shadow:0 0 0 3px rgba(79,209,165,.16);
    }

    /* Fecha */
    .navbar .nav-date{
        display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border:1px solid var(--nb-line);border-radius:12px;
        background:rgba(255,255,255,.04);color:#c9ccd8;font-size:12px;font-weight:600;white-space:nowrap;text-transform:capitalize;
    }
    .navbar .nav-date svg{width:15px;height:15px;color:#ff7a87}

    /* Notificaciones */
    .navbar .notification-link{text-decoration:none}
    .navbar .notification-count{
        position:absolute;top:-6px;right:-6px;display:inline-flex;align-items:center;justify-content:center;
        min-width:19px;height:19px;padding:0 5px;border:2px solid #0d0e13;border-radius:999px;
        color:#fff;background:linear-gradient(135deg,#f04353,#c92d3d);font-size:9px;font-weight:800;line-height:1;
        animation:nbPulse 2.2s infinite;
    }
    @keyframes nbPulse{0%,100%{box-shadow:0 0 0 0 rgba(240,67,83,.55)}50%{box-shadow:0 0 0 6px rgba(240,67,83,0)}}

    .navbar .nav-sep{width:1px;height:28px;background:var(--nb-line)}

    /* Perfil */
    .navbar .profile{
        display:flex;align-items:center;gap:11px;min-width:0;padding:5px 14px 5px 5px;
        border:1px solid var(--nb-line);border-radius:999px;background:rgba(255,255,255,.04);
        transition:border-color .2s,background .2s;
    }
    .navbar .profile:hover{border-color:rgba(240,67,83,.35);background:rgba(255,255,255,.06)}
    .navbar .profile-avatar{
        position:relative;display:flex;align-items:center;justify-content:center;width:38px;height:38px;min-width:38px;
        border:2px solid rgba(240,67,83,.5);border-radius:50%;
        background:rgba(240,67,83,.13);color:#ff8c97;font-size:14px;font-weight:800;
        box-shadow:0 0 0 3px rgba(240,67,83,.07);
    }
    .navbar .profile-avatar:after{
        content:'';position:absolute;right:-2px;bottom:-2px;width:10px;height:10px;border-radius:50%;
        background:#4fd1a5;border:2px solid #101117;
    }
    .navbar .profile-avatar img{display:block;width:100%;height:100%;object-fit:cover;object-position:center;border-radius:50%}
    .navbar .profile-avatar-initial{display:flex;align-items:center;justify-content:center;width:100%;height:100%}
    .navbar .profile-avatar-initial[hidden]{display:none !important}
    .navbar .profile-info{min-width:0}
    .navbar .profile-info strong{display:block;max-width:170px;overflow:hidden;color:#f1f1f6;font-size:12.5px;font-weight:700;line-height:1.3;text-overflow:ellipsis;white-space:nowrap}
    .navbar .profile-info span{display:block;max-width:170px;margin-top:2px;overflow:hidden;color:#ff9aa3;font-size:10.5px;font-weight:700;line-height:1.3;text-overflow:ellipsis;white-space:nowrap}
    .navbar .navbar-logout-form{display:flex;align-items:center;margin:0}

    /* Responsive */
    @media (max-width:1100px){.navbar .nav-date{display:none}}
    @media (max-width:700px){
        .navbar{padding:0 14px;min-height:64px}
        .navbar .navbar-title span{display:none}
        .navbar .profile-info strong,.navbar .profile-info span{max-width:110px}
        .navbar .nav-sep{display:none}
    }
    @media (max-width:520px){
        .navbar .profile{padding:4px}
        .navbar .profile-info{display:none}
        .navbar .navbar-title strong{font-size:14px}
    }
</style>

<header class="navbar">

    
    <div class="navbar-left">
        <button type="button" class="menu-toggle" id="menuToggle" aria-label="Abrir o cerrar menú" aria-controls="sidebar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M4 6h16"/><path d="M4 12h12"/><path d="M4 18h16"/>
            </svg>
        </button>

        <div class="navbar-title">
            <strong>Panel Administrativo</strong>
            <span>Minisúper NANOS · En línea</span>
        </div>
    </div>

    
    <div class="navbar-right">

        <div class="nav-date">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>
            </svg>
            <?php echo e($fechaNav); ?>

        </div>

        <a href="<?php echo e($urlAlertasNavbar); ?>"
           class="nav-button notification-link"
           title="Ver alertas"
           aria-label="Ver alertas<?php echo e($alertasNoLeidasNavbar > 0 ? ', ' . $alertasNoLeidasNavbar . ' sin leer' : ''); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                <path d="M10 21h4"/>
            </svg>
            <?php if($alertasNoLeidasNavbar > 0): ?>
                <span class="notification-count" aria-hidden="true"><?php echo e($alertasNoLeidasNavbar > 99 ? '99+' : $alertasNoLeidasNavbar); ?></span>
            <?php endif; ?>
        </a>

        <span class="nav-sep" aria-hidden="true"></span>

        <div class="profile">
            <div class="profile-avatar">
                <?php if($fotoNav): ?>
                    <img src="<?php echo e($fotoNav); ?>" alt="Foto de <?php echo e($nombreCompletoNav); ?>" id="navbarProfilePhoto" decoding="async"
                         onerror="this.onerror=null;this.style.display='none';if(this.nextElementSibling){this.nextElementSibling.hidden=false;}">
                    <span class="profile-avatar-initial" id="navbarProfileInitial" aria-hidden="true" hidden><?php echo e($inicialNav); ?></span>
                <?php else: ?>
                    <span class="profile-avatar-initial" id="navbarProfileInitial" aria-hidden="true"><?php echo e($inicialNav); ?></span>
                <?php endif; ?>
            </div>

            <div class="profile-info">
                <strong title="<?php echo e($nombreCompletoNav); ?>"><?php echo e($nombreCompletoNav); ?></strong>
                <span title="<?php echo e($rolNav); ?>"><?php echo e($rolNav); ?></span>
            </div>
        </div>

        <form class="navbar-logout-form" method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-button" title="Cerrar sesión" aria-label="Cerrar sesión">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/>
                </svg>
            </button>
        </form>
    </div>
</header><?php /**PATH C:\xampp\htdocs\nanosminisuper20262.1\resources\views/admin/components/navbar.blade.php ENDPATH**/ ?>