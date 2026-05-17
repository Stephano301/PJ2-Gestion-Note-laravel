@php
    $admin         = \App\Models\AdminProfile::getInstance();
    $notifCount    = \App\Models\Notification::nonLues();
    $notifications = \App\Models\Notification::dernieres();
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion des Notes')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --sidebar-bg:     #1a1f36;
            --sidebar-hover:  #252d4a;
            --sidebar-active: #6c63ff;
            --primary:        #6c63ff;
            --primary-light:  #ede9ff;
            --success:        #22c55e;
            --warning:        #f59e0b;
            --danger:         #ef4444;
            --info:           #3b82f6;
            --orange:         #f97316;
            --text-sidebar:   #a0aec0;
            --body-bg:        #f4f6fb;
        }

        * { font-family: 'Inter', sans-serif; }
        h1,h2,h3,h4,h5,h6,
        .navbar-brand, .nav-label { font-family: 'Poppins', sans-serif; }

        body { background: var(--body-bg); min-height: 100vh; }

        /* ── Sidebar ── */
        #sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: all .3s;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .sidebar-brand .brand-icon {
            width: 40px; height: 40px;
            background: var(--primary);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 18px;
        }

        .sidebar-brand .brand-text {
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.2;
        }

        .sidebar-brand .brand-sub {
            color: var(--text-sidebar);
            font-size: 11px;
        }

        .sidebar-nav { padding: 16px 0; flex: 1; }

        .nav-section-title {
            color: rgba(160,174,192,.5);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 12px 24px 6px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 24px;
            color: var(--text-sidebar);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all .2s;
        }

        .sidebar-link:hover {
            background: var(--sidebar-hover);
            color: #fff;
            border-left-color: rgba(108,99,255,.4);
        }

        .sidebar-link.active {
            background: rgba(108,99,255,.15);
            color: #fff;
            border-left-color: var(--primary);
        }

        .sidebar-link .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,.07);
        }

        /* ── Avatar initiales ── */
        .avatar-initiales {
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), #9b89ff);
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* ── Main content ── */
        #main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Topbar ── */
        #topbar {
            background: #fff;
            padding: 0 28px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e9ecef;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }

        .topbar-title {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            font-weight: 600;
            color: #1a1f36;
            margin: 0;
        }

        .topbar-right { display: flex; align-items: center; gap: 16px; }

        /* ── Page content ── */
        .page-content { padding: 28px; flex: 1; }

        /* ── Cards stat ── */
        .stat-card {
            border-radius: 14px;
            padding: 24px;
            color: #fff;
            position: relative;
            overflow: hidden;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,.1);
        }

        .stat-card .stat-icon {
            position: absolute;
            right: 20px; top: 50%;
            transform: translateY(-50%);
            font-size: 48px;
            opacity: .2;
        }

        .stat-card .stat-value {
            font-family: 'Poppins', sans-serif;
            font-size: 32px;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: 13px;
            opacity: .85;
            margin-top: 6px;
        }

        .stat-card .stat-sub {
            font-size: 12px;
            opacity: .7;
            margin-top: 4px;
        }

        .stat-bg-violet  { background: linear-gradient(135deg,#6c63ff,#9b89ff); }
        .stat-bg-blue    { background: linear-gradient(135deg,#3b82f6,#60a5fa); }
        .stat-bg-green   { background: linear-gradient(135deg,#22c55e,#4ade80); }
        .stat-bg-orange  { background: linear-gradient(135deg,#f97316,#fb923c); }

        /* ── Cards générales ── */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #f1f3f5;
            border-radius: 14px 14px 0 0 !important;
            padding: 18px 22px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 15px;
            color: #1a1f36;
        }

        /* ── Boutons ── */
        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            font-weight: 500;
            border-radius: 8px;
            padding: 8px 18px;
        }

        .btn-primary:hover {
            background: #5a52d5;
            border-color: #5a52d5;
        }

        .btn-outline-primary {
            border-color: var(--primary);
            color: var(--primary);
            border-radius: 8px;
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: #fff;
        }

        /* ── Badges mention ── */
        .badge-mention {
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
        }

        /* ── Table ── */
        .table thead th {
            background: #f8f9ff;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #6b7280;
            border-bottom: 2px solid #e9ecef;
            padding: 14px 16px;
        }

        .table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 14px;
            border-bottom: 1px solid #f1f3f5;
            color: #374151;
        }

        .table tbody tr:hover { background: #fafbff; }

        /* ── Formulaires ── */
        .form-label {
            font-weight: 500;
            font-size: 13px;
            color: #374151;
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1.5px solid #e5e7eb;
            font-size: 14px;
            padding: 10px 14px;
            transition: all .2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(108,99,255,.12);
        }

        /* ── Alertes flash ── */
        .alert {
            border-radius: 10px;
            border: none;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success { background: #dcfce7; color: #15803d; }
        .alert-danger  { background: #fee2e2; color: #b91c1c; }

        /* ── Breadcrumb ── */
        .breadcrumb { font-size: 13px; margin-bottom: 0; }
        .breadcrumb-item.active { color: #6b7280; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-260px); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }

        /* ══════════════ MODE DARK ══════════════ */
        body.dark-mode {
            --body-bg:    #0f1117;
            --sidebar-bg: #13151e;
            background:   #0f1117;
        }

        body.dark-mode #topbar {
            background:   #1a1d2e;
            border-color: #2a2d3e;
            box-shadow:   0 1px 4px rgba(0,0,0,.3);
        }

        body.dark-mode .topbar-title       { color: #e2e8f0; }
        body.dark-mode .page-content       { background: #0f1117; }

        body.dark-mode .card {
            background: #1a1d2e;
            box-shadow: 0 2px 10px rgba(0,0,0,.3);
        }

        body.dark-mode .card-header {
            background:   #1a1d2e;
            border-color: #2a2d3e;
            color:        #e2e8f0;
        }

        body.dark-mode .card-body { color: #cbd5e1; }

        body.dark-mode .table thead th {
            background:   #13151e;
            color:        #94a3b8;
            border-color: #2a2d3e;
        }

        body.dark-mode .table tbody td {
            color:        #cbd5e1;
            border-color: #2a2d3e;
        }

        body.dark-mode .table tbody tr:hover { background: #1e2235; }

        body.dark-mode .form-control,
        body.dark-mode .form-select {
            background:   #13151e;
            border-color: #2a2d3e;
            color:        #e2e8f0;
        }

        body.dark-mode .form-control:focus,
        body.dark-mode .form-select:focus {
            background:   #13151e;
            border-color: var(--primary);
            color:        #e2e8f0;
        }

        body.dark-mode .form-control::placeholder { color: #64748b; }
        body.dark-mode .form-label                { color: #94a3b8; }

        body.dark-mode .input-group-text {
            background:   #13151e;
            border-color: #2a2d3e;
            color:        #94a3b8;
        }

        body.dark-mode .btn-outline-secondary {
            border-color: #2a2d3e;
            color:        #94a3b8;
        }

        body.dark-mode .breadcrumb-item.active { color: #64748b; }
        body.dark-mode .breadcrumb-item a      { color: var(--primary) !important; }
        body.dark-mode .text-muted             { color: #64748b !important; }

        body.dark-mode .modal-content {
            background:   #1a1d2e;
            border-color: #2a2d3e;
        }

        body.dark-mode .modal-header,
        body.dark-mode .modal-footer  { border-color: #2a2d3e; }
        body.dark-mode .modal-title   { color: #e2e8f0; }

        body.dark-mode .list-group-item {
            background:   #1a1d2e;
            border-color: #2a2d3e;
            color:        #cbd5e1;
        }

        body.dark-mode .pagination .page-link {
            background:   #1a1d2e;
            border-color: #2a2d3e;
            color:        #94a3b8;
        }

        body.dark-mode .pagination .page-item.active .page-link {
            background:   var(--primary);
            border-color: var(--primary);
        }

        body.dark-mode #notif-dropdown {
            background:   #1a1d2e !important;
            border-color: #2a2d3e !important;
        }

        body.dark-mode #notif-dropdown [style*="background:#fff"] {
            background: #1a1d2e !important;
        }

        body.dark-mode #notif-dropdown [style*="color:#1a1f36"] {
            color: #e2e8f0 !important;
        }

        body.dark-mode #notif-dropdown [style*="color:#6b7280"] {
            color: #94a3b8 !important;
        }

        body.dark-mode #notif-dropdown [style*="border-bottom:1px solid #f1f3f5"],
        body.dark-mode #notif-dropdown [style*="border-top:1px solid #f1f3f5"],
        body.dark-mode #notif-dropdown [style*="border-bottom:1px solid #f8f9fa"] {
            border-color: #2a2d3e !important;
        }

        /* ── Bouton toggle dark mode ── */
        .btn-dark-toggle {
            width: 38px; height: 38px;
            border-radius: 50%;
            border: 1.5px solid #e5e7eb;
            background: transparent;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: #6b7280;
            transition: all .2s;
            font-size: 15px;
        }

        .btn-dark-toggle:hover {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary);
        }

        body.dark-mode .btn-dark-toggle {
            border-color: #2a2d3e;
            color: #94a3b8;
        }

        body.dark-mode .btn-dark-toggle:hover {
            background: rgba(108,99,255,.2);
            color: var(--primary);
        }

        /* ── Notif dropdown non lu ── */
        .notif-unread { background: #f8f9ff !important; }
        body.dark-mode .notif-unread { background: #1e2235 !important; }
    </style>

    @yield('styles')
</head>
<body>

<!-- ══════════════ SIDEBAR ══════════════ -->
<div id="sidebar">

    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-3">
            <div class="brand-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div>
                <div class="brand-text">Gestion des Notes</div>
                <div class="brand-sub">Application Laravel</div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <div class="nav-section-title">Principal</div>

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie nav-icon"></i>
            <span>Tableau de bord</span>
        </a>

        <a href="{{ route('etudiants.index') }}"
           class="sidebar-link {{ request()->routeIs('etudiants.*') && !request()->routeIs('etudiants.recherche') ? 'active' : '' }}">
            <i class="fa-solid fa-user-graduate nav-icon"></i>
            <span>Étudiants</span>
        </a>

        <a href="{{ route('notes.index') }}"
           class="sidebar-link {{ request()->routeIs('notes.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-pen nav-icon"></i>
            <span>Notes</span>
        </a>

        <div class="nav-section-title mt-2">Analyse</div>

        <a href="{{ route('etudiants.recherche') }}"
           class="sidebar-link {{ request()->routeIs('etudiants.recherche') ? 'active' : '' }}">
            <i class="fa-solid fa-magnifying-glass nav-icon"></i>
            <span>Recherche</span>
        </a>

        <a href="{{ route('statistiques') }}"
           class="sidebar-link {{ request()->routeIs('statistiques') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line nav-icon"></i>
            <span>Statistiques</span>
        </a>
    </nav>

    <!-- Footer sidebar -->
    <div class="sidebar-footer">

        {{-- Profil admin --}}
        <a href="{{ route('admin.profile') }}"
           class="d-flex align-items-center gap-3 text-decoration-none"
           title="Gérer mon profil">

            @if($admin->photo_url)
                <img src="{{ $admin->photo_url }}"
                     alt="Photo Admin"
                     style="width:38px;height:38px;border-radius:50%;
                            object-fit:cover;border:2px solid var(--primary);
                            flex-shrink:0;">
            @else
                <div class="avatar-initiales"
                     style="width:38px;height:38px;font-size:13px;">
                    {{ $admin->initiales }}
                </div>
            @endif

            <div class="overflow-hidden">
                <div style="color:#fff;font-size:13px;font-weight:600;
                            white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ $admin->nom }}
                </div>
                <div style="color:var(--text-sidebar);font-size:11px;">
                    Administrateur
                </div>
            </div>

            <i class="fa-solid fa-pen-to-square ms-auto"
               style="color:var(--text-sidebar);font-size:12px;flex-shrink:0;"></i>
        </a>

        {{-- Toggle Dark Mode sidebar --}}
        <div class="mt-3 d-flex align-items-center justify-content-between px-1">
            <span style="color:var(--text-sidebar);font-size:12px;">
                <i class="fa-solid fa-circle-half-stroke me-2"></i>Mode sombre
            </span>
            <div id="sidebar-theme-toggle"
                 onclick="toggleTheme()"
                 style="width:40px;height:22px;border-radius:11px;
                        background:#2a2d3e;cursor:pointer;
                        position:relative;transition:background .3s;">
                <div id="sidebar-toggle-dot"
                     style="width:16px;height:16px;border-radius:50%;
                            background:#fff;position:absolute;
                            top:3px;left:3px;transition:left .3s;"></div>
            </div>
        </div>

    </div>
</div>

<!-- ══════════════ MAIN CONTENT ══════════════ -->
<div id="main-content">

    <!-- Topbar -->
    <div id="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm d-md-none" id="sidebarToggle">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="topbar-title">@yield('page-title', 'Tableau de bord')</h1>
        </div>

        <div class="topbar-right">

            {{-- ✅ Bouton Dark / Light --}}
            <button class="btn-dark-toggle" id="btn-theme"
                    onclick="toggleTheme()" title="Changer le thème">
                <i class="fa-solid fa-moon" id="theme-icon"></i>
            </button>

            {{-- ✅ Cloche Notifications --}}
            <div class="position-relative">
                <button class="btn-dark-toggle position-relative"
                        id="btn-notif"
                        onclick="toggleNotif()"
                        title="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    @if($notifCount > 0)
                        <span id="notif-badge"
                              style="position:absolute;top:-4px;right:-4px;
                                     width:18px;height:18px;border-radius:50%;
                                     background:var(--danger);color:#fff;
                                     font-size:10px;font-weight:700;
                                     display:flex;align-items:center;justify-content:center;
                                     border:2px solid #fff;">
                            {{ $notifCount > 9 ? '9+' : $notifCount }}
                        </span>
                    @endif
                </button>

                {{-- Dropdown notifications --}}
                <div id="notif-dropdown"
                     style="display:none;position:absolute;right:0;top:48px;
                            width:340px;background:#fff;border-radius:14px;
                            box-shadow:0 10px 40px rgba(0,0,0,.15);
                            border:1px solid #e9ecef;z-index:9999;overflow:hidden;">

                    {{-- Header --}}
                    <div style="padding:16px 20px;border-bottom:1px solid #f1f3f5;
                                display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-family:'Poppins',sans-serif;font-weight:600;
                                     font-size:14px;color:#1a1f36;">
                            Notifications
                            @if($notifCount > 0)
                                <span style="background:var(--danger);color:#fff;
                                             border-radius:20px;padding:2px 8px;
                                             font-size:11px;margin-left:6px;">
                                    {{ $notifCount }}
                                </span>
                            @endif
                        </span>
                        @if($notifCount > 0)
                            <form action="{{ route('notifications.toutesLues') }}" method="POST">
                                @csrf
                                <button type="submit"
                                        style="background:none;border:none;
                                               color:var(--primary);font-size:12px;
                                               cursor:pointer;font-weight:500;">
                                    Tout marquer lu
                                </button>
                            </form>
                        @endif
                    </div>

                    {{-- Liste notifications --}}
                    <div style="max-height:320px;overflow-y:auto;">
                        @forelse($notifications as $notif)
                            <div class="{{ $notif->lu ? '' : 'notif-unread' }}"
                                 style="padding:14px 20px;border-bottom:1px solid #f8f9fa;
                                        display:flex;align-items:flex-start;gap:12px;">

                                {{-- Icône colorée --}}
                                <div style="width:36px;height:36px;border-radius:50%;
                                            background:{{ $notif->couleur }}20;
                                            display:flex;align-items:center;justify-content:center;
                                            flex-shrink:0;">
                                    <i class="fa-solid {{ $notif->icone }}"
                                       style="color:{{ $notif->couleur }};font-size:14px;"></i>
                                </div>

                                {{-- Contenu --}}
                                <div class="flex-grow-1 overflow-hidden">
                                    <div style="font-size:13px;
                                                font-weight:{{ $notif->lu ? '400' : '600' }};
                                                color:#1a1f36;white-space:nowrap;
                                                overflow:hidden;text-overflow:ellipsis;">
                                        {{ $notif->titre }}
                                    </div>
                                    <div style="font-size:12px;color:#6b7280;margin-top:2px;">
                                        {{ $notif->message }}
                                    </div>
                                    <div style="font-size:11px;color:#9ca3af;margin-top:4px;">
                                        <i class="fa-regular fa-clock me-1"></i>
                                        {{ $notif->created_at->diffForHumans() }}
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="d-flex flex-column gap-1">
                                    @if(!$notif->lu)
                                        <form action="{{ route('notifications.lue', $notif) }}"
                                              method="POST">
                                            @csrf
                                            <button type="submit" title="Marquer lu"
                                                    style="background:none;border:none;
                                                           color:var(--primary);cursor:pointer;
                                                           font-size:13px;padding:2px;">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('notifications.supprimer', $notif) }}"
                                          method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" title="Supprimer"
                                                style="background:none;border:none;
                                                       color:#ef4444;cursor:pointer;
                                                       font-size:13px;padding:2px;">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div style="padding:40px 20px;text-align:center;color:#9ca3af;">
                                <i class="fa-regular fa-bell-slash"
                                   style="font-size:32px;margin-bottom:10px;display:block;"></i>
                                Aucune notification
                            </div>
                        @endforelse
                    </div>

                    {{-- Footer supprimer tout --}}
                    @if($notifications->count() > 0)
                        <div style="padding:12px 20px;border-top:1px solid #f1f3f5;
                                    text-align:center;">
                            <form action="{{ route('notifications.supprimerToutes') }}"
                                  method="POST"
                                  onsubmit="return confirm('Supprimer toutes les notifications ?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        style="background:none;border:none;color:#ef4444;
                                               font-size:12px;cursor:pointer;font-weight:500;">
                                    <i class="fa-solid fa-trash me-1"></i>Tout supprimer
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ✅ Avatar Admin --}}
            <a href="{{ route('admin.profile') }}"
               class="d-flex align-items-center gap-2 text-decoration-none">

                @if($admin->photo_url)
                    <img src="{{ $admin->photo_url }}"
                         alt="Photo Admin"
                         style="width:38px;height:38px;border-radius:50%;
                                object-fit:cover;border:2px solid var(--primary);">
                @else
                    <div class="avatar-initiales"
                         style="width:38px;height:38px;font-size:13px;">
                        {{ $admin->initiales }}
                    </div>
                @endif

                <div class="d-none d-md-block">
                    <div style="font-size:13px;font-weight:600;color:#1a1f36;">
                        {{ $admin->nom }}
                    </div>
                    <div style="font-size:11px;color:#6b7280;">Administrateur</div>
                </div>
            </a>

        </div>
    </div>

    <!-- Flash messages -->
    <div class="px-4 pt-3">
        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 alert-dismissible fade show">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 alert-dismissible fade show">
                <i class="fa-solid fa-circle-xmark"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Contenu de la page -->
    <div class="page-content">
        @yield('content')
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ══════════ SIDEBAR TOGGLE MOBILE ══════════
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('show');
});

// ══════════ AUTO-FERMER ALERTES ══════════
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
        bsAlert.close();
    });
}, 4000);

// ══════════ MODE DARK / LIGHT ══════════
function applyTheme(dark) {
    const icon   = document.getElementById('theme-icon');
    const dot    = document.getElementById('sidebar-toggle-dot');
    const toggle = document.getElementById('sidebar-theme-toggle');

    if (dark) {
        document.body.classList.add('dark-mode');
        if (icon)   { icon.classList.remove('fa-moon'); icon.classList.add('fa-sun'); }
        if (dot)    dot.style.left = '21px';
        if (toggle) toggle.style.background = 'var(--primary)';
    } else {
        document.body.classList.remove('dark-mode');
        if (icon)   { icon.classList.remove('fa-sun'); icon.classList.add('fa-moon'); }
        if (dot)    dot.style.left = '3px';
        if (toggle) toggle.style.background = '#2a2d3e';
    }
}

function toggleTheme() {
    const isDark = document.body.classList.contains('dark-mode');
    localStorage.setItem('theme', isDark ? 'light' : 'dark');
    applyTheme(!isDark);
}

// Appliquer le thème sauvegardé au chargement
document.addEventListener('DOMContentLoaded', () => {
    applyTheme(localStorage.getItem('theme') === 'dark');
});

// ══════════ NOTIFICATIONS DROPDOWN ══════════
function toggleNotif() {
    const dropdown = document.getElementById('notif-dropdown');
    dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
}

// Fermer si clic ailleurs
document.addEventListener('click', (e) => {
    const btn      = document.getElementById('btn-notif');
    const dropdown = document.getElementById('notif-dropdown');
    if (dropdown && btn && !btn.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = 'none';
    }
});
</script>

@stack('scripts')
</body>
</html>