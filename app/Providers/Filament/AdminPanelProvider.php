<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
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
use Illuminate\Support\Facades\Blade; // Penting untuk memanggil CSS kustom

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            
            // --- 1. BRANDING & WARNA MEWAH ---
            ->brandName('DHIMAS JAYA ADMIN')
            ->colors([
                'primary' => Color::Amber, // Warna Emas
                'gray' => Color::Slate,    // Warna Gelap Elegan
            ])
            ->font('Playfair Display') // Font Serif "Mahal"
            
            // --- 2. INJECT CSS "SULTAN" ---
            // Ini akan memanggil file theme.blade.php yang tadi dibuat
            ->renderHook(
                'panels::body.end',
                fn (): string => Blade::render("@include('filament.admin.theme')")
            )
            
            // --- 3. UI & UX MODERN ---
            ->sidebarCollapsibleOnDesktop() // Menu bisa melipat
            ->spa() // Mode Single Page App (Pindah halaman instan)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])

            // --- 4. PLUGINS ---
            ->plugins([
                new \Saade\FilamentFullCalendar\FilamentFullCalendarPlugin(),
            ])

            // --- 5. KONFIGURASI BAWAAN (JANGAN DIHAPUS) ---
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                // Widgets\AccountWidget::class,
                // Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}