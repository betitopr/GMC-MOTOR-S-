@extends('layouts.gmc-auth')

@section('title', "GMC Motor's — Punto de Venta")

@section('content')
    {{-- Vista 3 — Login vendedor / POS --}}
    <div class="gmc-split">
        <aside class="gmc-split-left">
            <h2>Panel Punto de Venta</h2>
            <x-heroicon-o-banknotes class="gmc-panel-icon text-white" aria-hidden="true" />
        </aside>

        <div class="gmc-split-right">
            <div class="gmc-login-card">
                {{-- Coloca tu logo en public/assets/logo.svg --}}
                <a href="{{ route('home') }}" class="block">
                    <img
                        src="{{ asset('assets/logo.svg') }}"
                        alt="GMC Motor's"
                        class="gmc-login-logo"
                        width="130"
                    >
                </a>

                <h2 class="gmc-login-welcome">Bienvenido</h2>
                <p class="gmc-login-hint">Ingresa tu correo corporativo</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="gmc-field">
                        <label for="email">Correo</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="gmc-input @error('email') border-red-400 @enderror"
                        >
                        @error('email')
                            <p class="gmc-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="gmc-field">
                        <label for="password">Contraseña</label>
                        <div class="gmc-input-wrap">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                class="gmc-input has-toggle"
                            >
                            <button
                                type="button"
                                class="gmc-toggle-pw"
                                data-gmc-toggle-password="password"
                                aria-label="Mostrar contraseña"
                            >
                                <span data-gmc-pw-icon="eye">
                                    <x-heroicon-o-eye class="h-5 w-5" />
                                </span>
                                <span data-gmc-pw-icon="eye-slash" class="hidden">
                                    <x-heroicon-o-eye-slash class="h-5 w-5" />
                                </span>
                            </button>
                        </div>
                    </div>

                    <label class="gmc-remember">
                        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        Recordarme
                    </label>

                    <button type="submit" class="gmc-btn-primary">Ingresar</button>
                </form>

                <p class="gmc-footer-link">
                    ¿Administrador de panel?
                    <a href="{{ route('filament.admin.auth.login') }}" data-gmc-nav>Acceso al Panel Administrativo</a>
                </p>
            </div>
        </div>
    </div>
@endsection
