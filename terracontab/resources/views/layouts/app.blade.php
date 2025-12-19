<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - TerraContab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body class="dash-body">

    <aside class="dash-sidebar d-none d-lg-flex">
        <div class="sidebar-header">
            <div class="sidebar-logo">TC</div>
            <span class="sidebar-title">TerraContab</span>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Principal
            </a>

            <a href="{{ route('proyectos.index') }}"
               class="sidebar-link {{ request()->routeIs('proyectos.*') || request()->routeIs('terrenos.*') ? 'active' : '' }}">
                Terrenos
            </a>

            <a href="{{ route('clientes.index') }}"
               class="sidebar-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                Clientes
            </a>

            <a href="{{ route('reservas.index') }}"
               class="sidebar-link {{ request()->routeIs('reservas.*') ? 'active' : '' }}">
                Reservas
            </a>

            <a href="{{ route('contratos.index') }}"
               class="sidebar-link {{ request()->routeIs('contratos.*') || request()->routeIs('pagos.*') ? 'active' : '' }}">
                Contratos
            </a>

            <a href="#" class="sidebar-link">Facturas</a>
            <a href="#" class="sidebar-link">Configuración</a>
            <a href="#" class="sidebar-link">Reportes</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="mt-auto p-3">
            @csrf
            <button class="btn btn-outline-light w-100 btn-sm">Cerrar sesión</button>
        </form>
    </aside>

    <div class="offcanvas offcanvas-start dash-offcanvas d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header">
            <div class="d-flex align-items-center gap-2">
                <div class="sidebar-logo">TC</div>
                <strong id="mobileSidebarLabel">TerraContab</strong>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
        </div>

        <div class="offcanvas-body p-0">
            <nav class="sidebar-menu p-3">
                <a href="{{ route('dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Principal
                </a>

                <a href="{{ route('proyectos.index') }}"
                   class="sidebar-link {{ request()->routeIs('proyectos.*') || request()->routeIs('terrenos.*') ? 'active' : '' }}">
                    Terrenos
                </a>

                <a href="{{ route('clientes.index') }}"
                   class="sidebar-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                    Clientes
                </a>

                <a href="{{ route('reservas.index') }}"
                   class="sidebar-link {{ request()->routeIs('reservas.*') ? 'active' : '' }}">
                    Reservas
                </a>

                <a href="{{ route('contratos.index') }}"
                   class="sidebar-link {{ request()->routeIs('contratos.*') || request()->routeIs('pagos.*') ? 'active' : '' }}">
                    Contratos
                </a>

                <a href="#" class="sidebar-link">Facturas</a>
                <a href="#" class="sidebar-link">Configuración</a>
                <a href="#" class="sidebar-link">Reportes</a>

                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button class="btn btn-outline-light w-100 btn-sm">Cerrar sesión</button>
                </form>
            </nav>
        </div>
    </div>

    <main class="dash-main">
        <header class="topbar">
            <button class="btn btn-outline-success d-lg-none" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                ☰
            </button>

            <div class="topbar-user ms-auto">
                <span class="me-2 d-none d-sm-inline">{{ auth()->user()->name }}</span>
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" class="user-avatar" alt="User">
            </div>
        </header>

        <section class="dash-content container-fluid">
            @yield('content')
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @if (session('login_success'))
        <div class="modal fade" id="welcomeModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Acceso correcto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        {{ session('login_success') }}
                        <br><small>Has ingresado al sistema correctamente.</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                            Continuar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var modalEl = document.getElementById('welcomeModal');
                if (modalEl) new bootstrap.Modal(modalEl).show();
            });
        </script>
    @endif

</body>
</html>
