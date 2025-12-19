<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión - TerraContab</title>

    {{-- Favicon (no uses asset para una URL externa) --}}
    <link rel="icon" type="image/png"
          href="https://www.creativefabrica.com/wp-content/uploads/2023/05/29/Letter-TC-Logo-Design-Premium-Concept-Graphics-70868734-1.jpg">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Tus estilos --}}
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body class="auth-bg">

    <div class="auth-overlay d-flex align-items-center justify-content-center">
        <div class="auth-form-container">

            {{-- Logo --}}
            <div class="text-center mb-3">
                <div class="logo-badge">TC</div>
                <h5 class="fw-bold mt-2">TerraContab</h5>
                <p class="text-muted small">Panel contable para gestión de terrenos</p>
            </div>

            {{-- Formulario --}}
            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                {{-- MOSTRAR ERRORES SI LOS HAY --}}
                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        {{ $errors->first() }}
                    </div>
                @endif

                <h4 class="fw-semibold mb-3 text-center">Bienvenido de nuevo</h4>

                {{-- Correo --}}
                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="nombre@correo.com"
                           value="{{ old('email') }}"
                           required>
                </div>

                {{-- Contraseña con botón Mostrar --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <div class="input-group">
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            required
                        >
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            id="togglePassword"
                        >
                            Mostrar
                        </button>
                    </div>
                </div>

                {{-- Recordarme (opcional) --}}
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Recuérdame</label>
                </div>

                {{-- Botón login --}}
                <button class="btn btn-primary w-100 mb-2" type="submit">
                    Iniciar sesión
                </button>

                {{-- Google (decorativo por ahora) --}}
                <button type="button" class="btn btn-light w-100 mb-3 border">
                    G Continuar con Google
                </button>

                <p class="text-center small">
                    ¿No tienes una cuenta?
                    <a href="{{ route('register') }}">Crear cuenta</a>
                </p>
            </form>

        </div>
    </div>

    {{-- Script toggle contraseña --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePassword');

            if (passwordInput && toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const esPassword = passwordInput.type === 'password';
                    passwordInput.type = esPassword ? 'text' : 'password';
                    toggleBtn.textContent = esPassword ? 'Ocultar' : 'Mostrar';
                });
            }
        });
    </script>

    {{-- Bootstrap JS (si no lo tienes en el layout) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
