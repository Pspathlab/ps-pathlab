<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Filament\Pages\SiteSettings;
use Filament\Navigation\NavigationGroup;
use App\Filament\Resources\RoleResource;
use App\Filament\Resources\PermissionResource;
use Filament\Facades\Filament;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->authGuard('web')
            ->sidebarCollapsibleOnDesktop()
            ->sidebarFullyCollapsibleOnDesktop()
            ->login()
            ->colors(['primary' => Color::hex('#199aff'),])
            ->navigationGroups([
                NavigationGroup::make('Appointments')->icon('heroicon-o-calendar-days'),
                NavigationGroup::make('Booking Management')->icon('heroicon-o-clipboard-document-list'),
                NavigationGroup::make('Our Business Partner')->icon('heroicon-o-building-office-2'),
                NavigationGroup::make('Doctors')->icon('heroicon-o-plus-circle'),
                NavigationGroup::make('Master Setup')->icon('heroicon-o-cog-6-tooth'),
                NavigationGroup::make('Settings')->icon('heroicon-o-wrench-screwdriver'),
                NavigationGroup::make('User Management')->icon('heroicon-o-shield-check'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                 Pages\Dashboard::class,
                 \App\Filament\Pages\SiteSettings::class,
                 \App\Filament\Pages\BookAppointment::class,
                 \App\Filament\Pages\CreateBooking::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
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
            ])
            ->resources([
                RoleResource::class,
                PermissionResource::class,
            ])
            
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->renderHook(\Filament\View\PanelsRenderHook::HEAD_END, fn () => view('filament.custom.global-table-style'))
            ->brandName('Dashboard');
    }
}
