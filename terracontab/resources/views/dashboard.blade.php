<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> {{-- ✅ IMPORTANTE --}}
    <title>Dashboard - TerraContab</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSS del dashboard --}}
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body class="dash-body">

    {{-- ✅ SIDEBAR DESKTOP --}}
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

            <a href="#" class="sidebar-link">Pagos</a>
            <a href="#" class="sidebar-link">Facturas</a>
            <a href="#" class="sidebar-link">Configuración</a>
            <a href="#" class="sidebar-link">Reportes</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="mt-auto p-3">
            @csrf
            <button class="btn btn-outline-light w-100 btn-sm">Cerrar sesión</button>
        </form>
    </aside>

    {{-- ✅ OFFCANVAS MOBILE --}}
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

                <a href="#" class="sidebar-link">Pagos</a>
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

    {{-- ✅ CONTENIDO PRINCIPAL --}}
    <main class="dash-main">

        {{-- TOPBAR --}}
        <header class="topbar">
            {{-- Botón hamburguesa solo en móvil --}}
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

            {{-- SECCIÓN DE ANALYTICS --}}
            <div class="row g-4 mb-3">

                <div class="col-12 col-lg-8">
                    <div class="card dash-card analytics-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="card-title mb-0">Analytics</h6>
                                <button class="analytics-btn" type="button">3 Months</button>
                            </div>
                            <div class="mt-3">
                                <canvas id="chartAnalytics" height="140"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card dash-card kpi-card">
                        <div class="card-body">
                            <h6 class="card-title">Resumen de ventas</h6>

                            <div class="kpi-list">
                                <div class="kpi-item">
                                    <h3>230</h3>
                                    <p>Lotes vendidos</p>
                                </div>
                                <div class="kpi-item">
                                    <h3>2</h3>
                                    <p>Proyectos activos</p>
                                </div>
                                <div class="kpi-item">
                                    <h3>1500</h3>
                                    <p>Clientes registrados</p>
                                </div>
                            </div>

                            <div class="mt-3">
                                <canvas id="chartLine" height="110"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- SECCIÓN VISITORS + PROGRESOS --}}
            <div class="row g-4">

                <div class="col-12 col-lg-8">
                    <div class="card dash-card visitors-card">
                        <div class="card-body">
                            <h6 class="card-title">Visitors</h6>

                            <div class="row text-center mt-2 gy-2">
                                <div class="col-6 col-md">
                                    <h4>12.9K</h4>
                                    <p class="text-muted small">Visitas totales</p>
                                </div>
                                <div class="col-6 col-md">
                                    <h4>212.9K</h4>
                                    <p class="text-muted small">Tiempo leído</p>
                                </div>
                                <div class="col-6 col-md">
                                    <h4>65%</h4>
                                    <p class="text-muted small">Retención</p>
                                </div>
                                <div class="col-6 col-md">
                                    <h4>1m 45s</h4>
                                    <p class="text-muted small">Promedio sesión</p>
                                </div>
                            </div>

                            <div class="mt-3">
                                <canvas id="chartVisitors" height="110"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card dash-card progress-card">
                        <div class="card-body">
                            <h6 class="card-title">Estado de proyectos</h6>

                            <div class="progress-item">
                                <span>Proyecto A</span>
                                <div class="progress"><div class="progress-bar bg-success" style="width: 85%"></div></div>
                            </div>

                            <div class="progress-item">
                                <span>Proyecto B</span>
                                <div class="progress"><div class="progress-bar bg-info" style="width: 40%"></div></div>
                            </div>

                            <div class="progress-item">
                                <span>Proyecto C</span>
                                <div class="progress"><div class="progress-bar bg-warning" style="width: 65%"></div></div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

        </section>
    </main>

    {{-- JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        new Chart(document.getElementById('chartAnalytics'), {
            type: 'bar',
            data: { labels: ["Oct", "Nov", "Dec"], datasets: [{ data: [32,48,38] }] }
        });

        new Chart(document.getElementById('chartLine'), {
            type: 'line',
            data: { labels: ["Lun","Mar","Mié","Jue","Vie"], datasets: [{ data: [10,20,15,25,18], tension: .4 }] }
        });

        new Chart(document.getElementById('chartVisitors'), {
            type: 'line',
            data: { labels: ["Lun","Mar","Mié","Jue","Vie"], datasets: [{ data: [12,15,14,18,17], tension: .4 }] }
        });
    </script>

    {{-- MODAL BIENVENIDA --}}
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
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Continuar</button>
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
