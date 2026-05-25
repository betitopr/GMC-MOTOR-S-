{{-- GMC — Layout split-screen para login Filament (Livewire) --}}
@php
    $livewire ??= null;
    $renderHookScopes = $livewire?->getRenderHookScopes();
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
        @include('partials.gmc-auth-styles')
    @endpush

    @push('scripts')
        @include('partials.gmc-auth-transitions')
    @endpush

    <div id="gmc-page-root" class="gmc-split gmc-filament-wrap gmc-auth-body">
        {{-- Panel izquierdo: administración --}}
        <aside class="gmc-split-left">
            <h2>Panel Administrativo</h2>
            <div class="relative inline-flex gmc-panel-icon text-white" aria-hidden="true">
                <x-heroicon-o-cog-6-tooth class="absolute -bottom-1 -right-1 h-[38%] w-[38%]" />
            </div>
        </aside>

        {{-- Panel derecho: formulario Filament --}}
        <div class="gmc-split-right">
            <div class="gmc-login-card">
                {{-- Coloca tu logo en public/assets/logo.svg --}}
                <a href="{{ route('home') }}" class="block">
                    <img src="{{ asset('assets/logo.svg') }}" alt="GMC Motor's" class="gmc-login-logo" width="130">
                </a>

                {{ $slot }}

                <p class="gmc-footer-link">
                    ¿Ingresar al panel vendedor?
                    <a href="{{ route('login') }}" data-gmc-nav>clic aquí</a>
                </p>
            </div>
        </div>
    </div>
</x-filament-panels::layout.base>
