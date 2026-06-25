<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Gobierno de Tabasco') }} - @yield('title', 'Bienvenido')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Scripts -->
    @vite(['resources/js/app.ts', 'resources/js/theme.ts', 'resources/js/language.ts'])
</head>

<body>
    <noscript style="display:block;padding:20px;text-align:center;background:#dc3545;color:#fff;font-weight:bold;">
        Este sitio requiere JavaScript para funcionar correctamente. Por favor, actívalo en tu navegador.
    </noscript>
    <!-- Theme Toggle Button (Floating) -->
    <div class="floating-theme-toggle">
        <button class="theme-toggle-auth" id="theme-toggle" aria-label="Cambiar tema">
            <i id="theme-icon" class="bi bi-brightness-high-fill"></i>
        </button>
    </div>

    <div class="auth-container">
        <div class="auth-card">
            <div class="logo-container">
                <img id="auth-logo" src="{{ asset('images/logo-light.png') }}" alt="Logo Gobierno de Tabasco" loading="lazy">
            </div>

            @yield('content')
        </div>
    </div>

    <script>
        // Update logo based on theme
        document.addEventListener('DOMContentLoaded', function () {
            const logo = document.getElementById('auth-logo');
            const theme = localStorage.getItem('theme') || 'light';

            function updateLogo(currentTheme) {
                if (logo) {
                    logo.src = currentTheme === 'dark'
                        ? '{{ asset('images/logo-dark.png') }}'
                        : '{{ asset('images/logo-light.png') }}';
                }
            }

            updateLogo(theme);

            // Listen for theme changes to update logo
            const themeToggle = document.getElementById('theme-toggle');
            if (themeToggle) {
                themeToggle.addEventListener('click', function () {
                    setTimeout(() => {
                        const newTheme = document.documentElement.getAttribute('data-theme');
                        updateLogo(newTheme);
                    }, 100);
                });
            }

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