<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\CriticalStockWidget;
use App\Filament\Widgets\DailySalesWidget;
use App\Filament\Widgets\NoMovementWidget;
use App\Filament\Widgets\TopSellingProductsWidget;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Assets\Css;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName("GMC Motor's")
            ->brandLogo(asset('assets/logo.svg'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('assets/favicon.svg'))
            ->login(Login::class)
            ->colors([
                'primary' => Color::hex('#1a2f5a'),
                'gray' => Color::Slate,
                'warning' => Color::Amber,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->assets([
                Css::make('gmc-custom-styles', asset('css/filament-custom.css')),
            ])
            // Nota: Estilos del sidebar movidos a filament-custom.css
            // para evitar conflictos con selectores globales
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            // Registrar SOLO los widgets de negocio, excluyendo AccountWidget
            ->widgets([
                TopSellingProductsWidget::class,
                CriticalStockWidget::class,
                NoMovementWidget::class,
                DailySalesWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->plugins([
                FilamentShieldPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
