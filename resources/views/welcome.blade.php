<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.gmc-auth-head')
    <title>GMC Motor's — Sistema Integral</title>
</head>
<body class="gmc-auth-body">
    {{-- Vista 1 — Selección de rol (mockup landing) --}}
    <div id="gmc-page-root" class="gmc-welcome-shell">
        <main class="gmc-welcome-card">
            {{-- Coloca tu logo en public/assets/logo.svg --}}
            <img
                src="{{ asset('assets/logo.svg') }}"
                alt="GMC Motor's"
                class="gmc-welcome-logo"
                width="120"
            >
            <h1 class="gmc-welcome-title">Sistema Integral de GMC Motor's</h1>
            <p class="gmc-welcome-sub">
                Sistema de inventario, recepciones y punto de venta<br>
                Elige cómo continuar:
            </p>

            <div class="gmc-role-grid">
                <a
                    href="{{ route('filament.admin.auth.login') }}"
                    class="gmc-role-card"
                    data-gmc-nav
                >
                    <div class="relative inline-flex h-12 w-12 text-[#1a2f5a]" aria-hidden="true">
                        <x-heroicon-o-cog-6-tooth class="absolute -bottom-0.5 -right-0.5 h-5 w-5" />
                    </div>
                    <span>Administrador</span>
                </a>

                <a
                    href="{{ route('login') }}"
                    class="gmc-role-card"
                    data-gmc-nav
                >
                    <x-heroicon-o-banknotes class="h-12 w-12 text-[#1a2f5a]" aria-hidden="true" />
                    <span>Vendedor</span>
                </a>
            </div>
        </main>
    </div>
</body>
</html>
