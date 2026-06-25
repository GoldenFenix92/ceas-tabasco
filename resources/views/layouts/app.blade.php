<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Gobierno de Tabasco') }} - @yield('title', 'Admin')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}" id="favicon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" crossorigin="anonymous">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js" crossorigin="anonymous"></script>

    <script>
        (function () { const t = localStorage.getItem('theme') || 'light'; document.documentElement.setAttribute('data-theme', t); const s = localStorage.getItem('sidebarCollapsed') === 'true'; if (s) { document.documentElement.classList.add('sidebar-collapsed') } document.addEventListener('DOMContentLoaded', function () { const f = document.getElementById('favicon'); if (f) { f.href = t === 'dark' ? '{{asset("images/logo-dark.png")}}' : '{{asset("images/favicon.png")}}' } document.body.style.opacity = '1' }) })();
    </script>

    <style>
        :root {
            --bg-primary: #fff;
            --bg-secondary: #f8f9fa;
            --bg-sidebar: #fff;
            --text-primary: #212529;
            --text-secondary: #6c757d;
            --border-color: #dee2e6;
            --shadow: rgba(0, 0, 0, .1);
            --accent-burgundy: #8B1538;
            --accent-gold: #C9A961;
            --accent-dark: #3A3A3A;
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 70px;
            box-sizing: border-box
        }

        * {
            margin: 0;
            padding: 0
        }

        body {
            opacity: 0;
            transition: opacity .2s ease-in;
            font-family: Montserrat, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            font-size: 1rem;
            line-height: 1.5;
            -webkit-text-size-adjust: 100%
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            margin-top: 0;
            margin-bottom: .5rem;
            font-weight: 700;
            line-height: 1.2;
            color: var(--text-primary)
        }

        h1 {
            font-size: 2.5rem
        }

        h2 {
            font-size: 2rem
        }

        h3 {
            font-size: 1.75rem
        }

        h4 {
            font-size: 1.5rem
        }

        h5 {
            font-size: 1.25rem
        }

        h6 {
            font-size: 1rem
        }

        p {
            margin-top: 0;
            margin-bottom: 1rem
        }

        a {
            color: var(--bs-blue);
            text-decoration: none
        }

        a:hover {
            text-decoration: underline
        }

        .btn {
            display: inline-block;
            font-weight: 400;
            line-height: 1.5;
            color: var(--text-primary);
            text-align: center;
            vertical-align: middle;
            cursor: pointer;
            user-select: none;
            background-color: transparent;
            border: 1px solid transparent;
            padding: .375rem .75rem;
            font-size: 1rem;
            border-radius: .375rem;
            transition: all .15s
        }

        .btn:hover {
            text-decoration: none;
        }

        .btn-primary {
            color: #fff;
            background-color: var(--bs-blue);
            border-color: var(--bs-blue)
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
            text-decoration: none;
        }

        .btn-success {
            color: #fff;
            background-color: var(--bs-green);
            border-color: var(--bs-green)
        }

        .btn-success:hover {
            background-color: #157347;
            border-color: #146c43;
            text-decoration: none;
        }

        .btn-danger {
            color: #fff;
            background-color: var(--bs-red);
            border-color: var(--bs-red)
        }

        .btn-danger:hover {
            background-color: #bb2d3b;
            border-color: #b02a37;
            text-decoration: none;
        }

        .btn-sm {
            padding: .25rem .5rem;
            font-size: .875rem;
            border-radius: .25rem
        }

        .btn-link {
            color: var(--bs-blue);
            text-decoration: none
        }

        .btn-link:hover {
            color: #0a58ca;
            text-decoration: none;
        }

        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background-color: var(--bg-sidebar);
            border: 1px solid var(--border-color);
            border-radius: .375rem;
            box-shadow: 0 .125rem .25rem var(--shadow)
        }

        .card-body {
            flex: 1 1 auto;
            padding: 1rem
        }

        .card-title {
            margin-bottom: .5rem;
            font-size: 1.25rem;
            font-weight: 700
        }

        .form-control {
            display: block;
            width: 100%;
            padding: .375rem .75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: var(--text-primary);
            background-color: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: .375rem;
            transition: border-color .15s
        }

        .form-control:focus {
            color: var(--text-primary);
            background-color: var(--bg-primary);
            border-color: #86b7fe;
            outline: 0;
            box-shadow: 0 0 0 .25rem var(--focus-ring-color);
        }

        .form-label {
            margin-bottom: .5rem;
            font-weight: 500
        }

        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: var(--text-primary);
            border-collapse: collapse
        }

        .table th,
        .table td {
            padding: .5rem;
            border-bottom: 1px solid var(--border-color)
        }

        .table th {
            font-weight: 600;
            text-align: left;
            background-color: var(--bg-secondary)
        }

        .container-fluid {
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
            margin-right: auto;
            margin-left: auto
        }

        .d-flex {
            display: flex !important
        }

        .justify-content-between {
            justify-content: space-between !important
        }

        .align-items-center {
            align-items: center !important
        }

        .gap-3 {
            gap: 1rem !important
        }

        .mb-0 {
            margin-bottom: 0 !important
        }

        .mb-3 {
            margin-bottom: 1rem !important
        }

        .p-4 {
            padding: 1.5rem !important
        }

        .text-center {
            text-align: center !important
        }

        .text-end {
            text-align: right !important
        }

        .d-none {
            display: none !important
        }

        .d-md-block {
            display: none !important
        }

        @media(min-width:768px) {
            .d-md-block {
                display: block !important
            }

            .d-md-none {
                display: none !important
            }
        }

        .d-md-inline {
            display: none !important
        }

        @media(min-width:768px) {
            .d-md-inline {
                display: inline !important
            }
        }

        .rounded-circle {
            border-radius: 50% !important
        }

        .dropdown {
            position: relative
        }

        .dropdown-toggle {
            white-space: nowrap
        }

        .dropdown-toggle::after {
            display: inline-block;
            margin-left: .255em;
            vertical-align: .255em;
            content: "";
            border-top: .3em solid;
            border-right: .3em solid transparent;
            border-bottom: 0;
            border-left: .3em solid transparent
        }

        .dropdown-menu {
            position: absolute;
            z-index: 1000;
            display: none;
            min-width: 10rem;
            padding: .5rem 0;
            margin: 0;
            font-size: 1rem;
            color: var(--text-primary);
            background-color: var(--bg-sidebar);
            border: 1px solid var(--border-color);
            border-radius: .375rem;
            box-shadow: 0 .5rem 1rem var(--shadow)
        }

        .dropdown-menu.show {
            display: block
        }

        .dropdown-menu-end {
            right: 0;
            left: auto
        }

        .dropdown-item {
            display: block;
            width: 100%;
            padding: .25rem 1rem;
            clear: both;
            font-weight: 400;
            color: var(--text-primary);
            text-align: inherit;
            white-space: nowrap;
            background-color: transparent;
            border: 0
        }

        .dropdown-item:hover {
            color: var(--text-primary);
            background-color: var(--bg-secondary)
        }

        .dropdown-divider {
            height: 0;
            margin: .5rem 0;
            overflow: hidden;
            border-top: 1px solid var(--border-color)
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            z-index: 1000;
            transition: all .3s;
            overflow-y: auto
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width)
        }

        .main-content {
            margin-left: var(--sidebar-width);
            transition: margin-left .3s;
            min-height: 100vh;
            background-color: var(--bg-primary)
        }

        .main-content.expanded {
            margin-left: var(--sidebar-collapsed-width)
        }

        .navbar-custom {
            background-color: var(--bg-sidebar);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.5rem
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0
        }

        .sidebar-menu .menu-item {
            margin: 0
        }

        .sidebar-menu .menu-item a {
            display: flex;
            align-items: center;
            padding: .75rem 1rem;
            color: var(--text-secondary);
            transition: all .2s
        }

        .sidebar-menu .menu-item a:hover,
        .sidebar-menu .menu-item a.active {
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            text-decoration: none
        }

        .sidebar-menu .collapse {
            padding-left: 1rem
        }

        .sidebar-menu .collapse a {
            padding: .5rem 1rem;
            font-size: .9rem
        }

        .sidebar-header {
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: .75rem
        }

        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid var(--border-color);
            margin-top: auto
        }

        .list-unstyled {
            padding-left: 0;
            list-style: none
        }
    </style>
    <style>
        /* Permissions Modal Styles */
        .permission-module {
            margin-bottom: 1.5rem;
            padding: 1rem;
            background-color: var(--bg-secondary);
            border-radius: 0.375rem;
            border: 1px solid var(--border-color);
        }

        .permission-module h6 {
            margin-bottom: 0.75rem;
            color: var(--text-primary);
            font-weight: 600;
        }

        .permission-checkbox {
            margin-bottom: 0.5rem;
        }

        .permission-checkbox label {
            font-weight: normal;
            cursor: pointer;
            color: var(--text-primary);
            margin-left: 0.5rem;
        }

        #permissionsModal .modal-content,
        #auditLogsModal .modal-content {
            background-color: var(--bg-primary);
            color: var(--text-primary);
        }

        #permissionsModal .modal-header,
        #permissionsModal .modal-footer,
        #auditLogsModal .modal-header,
        #auditLogsModal .modal-footer {
            border-color: var(--border-color);
        }

        #permissionsModal .form-control,
        #permissionsModal .form-select {
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            border-color: var(--border-color);
        }

        #permissionsModal .form-label {
            color: var(--text-secondary);
        }
    </style>

    @vite(['resources/js/app.js', 'resources/js/theme.js', 'resources/js/language.js'])
</head>

<body>
    <noscript style="display:block;padding:20px;text-align:center;background:#dc3545;color:#fff;font-weight:bold;">
        Este sitio requiere JavaScript para funcionar correctamente. Por favor, actívalo en tu navegador.
    </noscript>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <img id="sidebar-logo" src="" alt="Logo Gobierno de Tabasco" loading="lazy">
                <script>document.getElementById('sidebar-logo').src = (localStorage.getItem('theme') === 'dark') ? '{{asset("images/logo-dark.png")}}' : '{{asset("images/logo-light.png")}}';</script>
            </div>
            <span class="logo-text">Gobierno de Tabasco</span>
        </div>
        <ul class="sidebar-menu">
            {{-- Dashboard Options --}}
            @can('view_dashboard_admin')
                <li class="menu-item"><a href="{{route('admin.dashboard')}}"
                        class="{{request()->routeIs('admin.dashboard') ? 'active' : ''}}"><i
                            class="bi bi-speedometer2"></i><span class="sidebar-text"
                            data-i18n="nav.dashboard">Dashboard</span></a></li>
            @endcan

            @cannot('view_dashboard_admin')
            <li class="menu-item"><a href="{{route('user.dashboard')}}"
                    class="{{request()->routeIs('user.dashboard') ? 'active' : ''}}"><i
                        class="bi bi-speedometer2"></i><span class="sidebar-text" data-i18n="nav.myPanel">Mi
                        Panel</span></a></li>
            @endcannot

            {{-- User Management --}}
            @can('manage_users')
                <li class="menu-item"><a href="{{route('admin.users')}}"
                        class="{{request()->routeIs('admin.users') ? 'active' : ''}}"><i class="bi bi-people"></i><span
                            class="sidebar-text" data-i18n="nav.users">Usuarios</span></a></li>
            @endcan

            {{-- Storage Management (Admin Only) --}}
            @if(Auth::user()->email === config('app.admin_email'))
                <li class="menu-item"><a href="{{route('admin.storage.index')}}"
                        class="{{request()->routeIs('admin.storage.*') ? 'active' : ''}}"><i class="bi bi-hdd"></i><span
                            class="sidebar-text">Almacenamiento</span></a></li>
            @endif

            {{-- Documents Module --}}
            @can('view_documents')
                <li class="menu-item"><a href="{{route('documents.index')}}"
                        class="{{request()->routeIs('documents.*') && !request()->routeIs('documents.trash') ? 'active' : ''}}"><i
                            class="bi bi-file-earmark-text"></i><span class="sidebar-text"
                            data-i18n="nav.documents">Documentos</span></a></li>
            @endcan

            {{-- Combustible Module --}}
            @if(\Illuminate\Support\Facades\Auth::user()->hasAnyPermission(['view_fuel_requests', 'manage_drivers', 'manage_units', 'manage_departments', 'manage_executives']))
                <li class="menu-item">
                    <a href="#combustibleSubmenu" data-bs-toggle="collapse"
                        class="{{request()->routeIs('combustible.*') ? 'active' : ''}}"><i class="bi bi-fuel-pump"></i><span
                            class="sidebar-text" data-i18n="nav.combustible">Combustible</span><i
                            class="bi bi-chevron-down ms-auto"></i></a>
                    <div class="collapse {{request()->routeIs('combustible.*') ? 'show' : ''}}" id="combustibleSubmenu">
                        <ul class="list-unstyled">
                            @can('view_fuel_requests')
                                <li><a href="{{route('combustible.solicitudes.index')}}"
                                        class="{{request()->routeIs('combustible.solicitudes.*') ? 'active' : ''}}"><i
                                            class="bi bi-file-text"></i><span class="sidebar-text"
                                            data-i18n="nav.requests">Solicitudes</span></a></li>
                            @endcan

                            @can('manage_executives')
                                <li><a href="{{route('combustible.directivos.index')}}"
                                        class="{{request()->routeIs('combustible.directivos.*') || request()->routeIs('combustible.choferes.*') ? 'active' : ''}}"><i
                                            class="bi bi-person-badge"></i><span class="sidebar-text"
                                            data-i18n="nav.staffManagement">Gestión de Personal</span></a></li>
                            @endcan

                            @can('manage_units')
                                <li><a href="{{route('combustible.unidades.index')}}"
                                        class="{{request()->routeIs('combustible.unidades.*') ? 'active' : ''}}"><i
                                            class="bi bi-truck"></i><span class="sidebar-text"
                                            data-i18n="nav.unitManagement">Gestión de Unidades</span></a></li>
                            @endcan

                            @can('manage_departments')
                                <li><a href="{{route('combustible.areas-solicitantes.index')}}"
                                        class="{{request()->routeIs('combustible.areas-solicitantes.*') ? 'active' : ''}}"><i
                                            class="bi bi-building"></i><span class="sidebar-text"
                                            data-i18n="nav.requestingAreas">Áreas Solicitantes</span></a></li>
                            @endcan
                        </ul>
                    </div>
                </li>
            @endif

            {{-- Configuration Module --}}
            @can('manage_database')
                <li class="menu-item">
        <a href="#configSubmenu" data-bs-toggle="collapse"
            class="{{request()->routeIs('admin.database.*') ? 'active' : ''}}"><i class="bi bi-gear"></i><span
                class="sidebar-text" data-i18n="nav.configuration">Configuración</span><i
                class="bi bi-chevron-down ms-auto"></i></a>
        <div class="collapse {{request()->routeIs('admin.database.*') ? 'show' : ''}} {{request()->routeIs('admin.database.analyzer*') ? 'show' : ''}}" id="configSubmenu">
                        <ul class="list-unstyled">
                            <li><a href="{{route('admin.database.index')}}"
                                    class="{{request()->routeIs('admin.database.index') || request()->routeIs('admin.database.backup') || request()->routeIs('admin.database.restore') || request()->routeIs('admin.database.reset') ? 'active' : ''}}"><i
                                        class="bi bi-database"></i><span class="sidebar-text"
                                        data-i18n="nav.databaseManagement">Gestión de Base de Datos</span></a></li>
                            <li><a href="{{route('admin.database.analyzer')}}"
                                    class="{{request()->routeIs('admin.database.analyzer*') ? 'active' : ''}}"><i
                                        class="bi bi-search-heart"></i><span class="sidebar-text"
                                        data-i18n="nav.dbAnalyzer">Analizador de DB</span></a></li>
                        </ul>
                    </div>
                </li>
            @endcan

            {{-- Reports Module --}}
            @can('import_excel')
                <li class="menu-item"><a href="{{route('reportes.index')}}"
                        class="{{request()->routeIs('reportes.*') ? 'active' : ''}}"><i
                            class="bi bi-file-earmark-excel"></i><span class="sidebar-text"
                            data-i18n="nav.excelReports">Reportes Excel</span></a></li>
            @endcan

            {{-- Correspondencia Module --}}
            <li class="menu-item">
                <a href="#correspondenciaSubmenu" data-bs-toggle="collapse"
                    class="{{request()->routeIs('correspondencia.*') ? 'active' : ''}}"><i
                        class="bi bi-envelope-paper"></i><span class="sidebar-text"
                        data-i18n="nav.correspondence">Control de Correspondencia</span><i
                        class="bi bi-chevron-down ms-auto"></i></a>
                <div class="collapse {{request()->routeIs('correspondencia.*') ? 'show' : ''}}"
                    id="correspondenciaSubmenu">
                    <ul class="list-unstyled">
                        <li><a href="{{route('correspondencia.gestion-datos')}}"
                                class="{{request()->routeIs('correspondencia.gestion-datos*') ? 'active' : ''}}"><i
                                    class="bi bi-database-gear"></i><span class="sidebar-text"
                                    data-i18n="nav.dataManagement">Gestión de Datos</span></a></li>
                        <li><a href="{{route('correspondencia.recepcionada.index')}}"
                                class="{{request()->routeIs('correspondencia.recepcionada.*') ? 'active' : ''}}"><i
                                    class="bi bi-inbox"></i><span class="sidebar-text"
                                    data-i18n="nav.receivedCorrespondence">Correspondencia Recepcionada</span></a></li>
                        @can('view_oficialia_partes')
                            <li><a href="{{route('correspondencia.oficialia-partes.index')}}"
                                    class="{{request()->routeIs('correspondencia.oficialia-partes.*') ? 'active' : ''}}"><i
                                        class="bi bi-archive"></i><span class="sidebar-text"
                                        data-i18n="nav.oficialiaPartes">Oficialía de Partes</span></a></li>
                        @endcan
                    </ul>
                </div>
            </li>


            @can('view_failure_reports')
                <li class="menu-item"><a href="{{route('reports.index')}}"
                        class="{{request()->routeIs('reports.*') || request()->routeIs('import.*') ? 'active' : ''}}"><i
                            class="bi bi-exclamation-triangle"></i><span class="sidebar-text"
                            data-i18n="nav.failureReport">Reporte de Fallos</span></a></li>
            @endcan
        </ul>
        <div class="sidebar-footer">
            <button class="language-toggle" id="language-toggle">
                <i class="bi bi-translate"></i>
                <span class="sidebar-text lang-text">ESP</span>
                <span class="lang-flag"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 12" width="18" height="12"><rect width="6" height="12" fill="#006847"/><rect x="6" width="6" height="12" fill="#fff"/><rect x="12" width="6" height="12" fill="#ce1126"/></svg></span>
            </button>
        </div>
    </aside>

    <div class="main-content" id="main-content">
        <nav class="navbar-custom d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle d-none d-md-block" id="sidebar-toggle"><i class="bi bi-list"></i></button>
                <button class="sidebar-toggle d-md-none" id="mobile-sidebar-toggle"><i class="bi bi-list"></i></button>
                <h5 class="mb-0">@yield('page-title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="theme-toggle" id="theme-toggle"><i id="theme-icon"
                        class="bi bi-brightness-high-fill"></i></button>
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none dropdown-toggle d-flex align-items-center gap-2"
                        type="button" id="userDropdown" data-bs-toggle="dropdown">
                        @if(\Illuminate\Support\Facades\Auth::user()->profile_photo_path)
                            <img src="{{asset('storage/' . \Illuminate\Support\Facades\Auth::user()->profile_photo_path)}}"
                                alt="Foto" class="rounded-circle" style="width:32px;height:32px;object-fit:cover">
                        @else
                            <i class="bi bi-person-circle" style="font-size:1.5rem"></i>
                        @endif
                        <span class="d-none d-md-inline">{{\Illuminate\Support\Facades\Auth::user()->name}}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{route('profile.edit')}}" data-i18n="auth.myProfile">Mi
                                Perfil</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{route('logout')}}">@csrf<button type="submit"
                                    class="dropdown-item" data-i18n="auth.logout">Cerrar Sesión</button></form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="container-fluid p-4">
            @if(session('success'))
                @php $isKey = \Illuminate\Support\Str::startsWith(session('success'), 'notifications.'); @endphp
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    @if($isKey)
                        <span data-i18n="{{ session('success') }}">{{ session('success') }}</span>
                    @else
                        {{ session('success') }}
                    @endif
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                @php $isKey = \Illuminate\Support\Str::startsWith(session('error'), 'notifications.'); @endphp
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    @if($isKey)
                        <span data-i18n="{{ session('error') }}">{{ session('error') }}</span>
                    @else
                        {{ session('error') }}
                    @endif
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('warning'))
                @php $isKey = \Illuminate\Support\Str::startsWith(session('warning'), 'notifications.'); @endphp
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    @if($isKey)
                        <span data-i18n="{{ session('warning') }}">{{ session('warning') }}</span>
                    @else
                        {{ session('warning') }}
                    @endif
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('info'))
                @php $isKey = \Illuminate\Support\Str::startsWith(session('info'), 'notifications.'); @endphp
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    @if($isKey)
                        <span data-i18n="{{ session('info') }}">{{ session('info') }}</span>
                    @else
                        {{ session('info') }}
                    @endif
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>

    <script>
        // Prevent double form submission
        document.addEventListener('submit', function (e) {
            const form = e.target;
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.dataset.allowDouble) {
                btn.disabled = true;
                setTimeout(() => { btn.disabled = false; }, 5000);
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar'), mainContent = document.getElementById('main-content'); if (document.documentElement.classList.contains('sidebar-collapsed')) { sidebar && sidebar.classList.add('collapsed'); mainContent && mainContent.classList.add('expanded') } const themeToggle = document.getElementById('theme-toggle'); if (themeToggle) { themeToggle.addEventListener('click', function () { setTimeout(() => { const theme = document.documentElement.getAttribute('data-theme'), logo = document.getElementById('sidebar-logo'), favicon = document.getElementById('favicon'); if (logo) { logo.src = theme === 'dark' ? '{{asset("images/logo-dark.png")}}' : '{{asset("images/logo-light.png")}}' } if (favicon) { favicon.href = theme === 'dark' ? '{{asset("images/logo-dark.png")}}' : '{{asset("images/favicon.png")}}' } }, 100) }) }

            // Password Toggle Logic
            document.querySelectorAll('.toggle-password').forEach(button => {
                button.addEventListener('click', function () {
                    const input = document.getElementById(this.dataset.target);
                    const icon = this.querySelector('i');
                    if (!input) return;

                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                });
            });
        });
    </script>
</body>

</html>