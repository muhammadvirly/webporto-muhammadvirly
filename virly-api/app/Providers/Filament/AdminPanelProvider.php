<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(\App\Filament\Pages\Auth\CustomLogin::class)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => Blade::render(<<<'HTML'
                    @if(request()->is('admin') || request()->is('admin/kelola-slideshow-video*') || request()->is('admin/katalog-aset-3d*') || request()->is('admin/pipeline-and-sop*') || request()->is('admin/pengalaman-proyek*') || request()->is('admin/pesan-and-sla-karier*') || request()->is('admin/pengaturan-sistem*') || request()->is('admin/profil-artist*'))
                        <link href="https://fonts.googleapis.com" rel="preconnect">
                        <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
                        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
                        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
                        <style>
                            .fi-sidebar, .fi-topbar, .fi-header, .fi-sidebar-close-overlay { display: none !important; }
                            .fi-layout, .fi-main-ctn, .fi-main, .fi-page, .fi-page > section, .fi-page-main, .fi-page-content {
                                padding: 0 !important;
                                margin: 0 !important;
                                max-width: 100% !important;
                                width: 100% !important;
                                min-width: 0 !important;
                                height: auto !important;
                                min-height: 0 !important;
                                overflow: visible !important;
                            }
                            .fi-layout {
                                display: block !important;
                            }
                            html {
                                margin: 0 !important;
                                padding: 0 !important;
                                height: auto !important;
                                min-height: 100% !important;
                                overflow-x: auto !important;
                                overflow-y: auto !important;
                                scrollbar-width: thin;
                            }
                            body, body.fi-body {
                                margin: 0 !important;
                                padding: 0 !important;
                                height: auto !important;
                                min-height: 100dvh !important;
                                overflow: visible !important;
                                overscroll-behavior-y: auto;
                                background-color: #faf8ff !important;
                            }
                        </style>
                        <script src="https://cdn.tailwindcss.com"></script>
                        <script>
                            tailwind.config = {
                                darkMode: "class",
                                theme: {
                                    extend: {
                                        colors: {
                                            "on-tertiary-fixed-variant": "#004883", "on-tertiary-fixed": "#001c39", "on-secondary-fixed": "#0d1c2e",
                                            "secondary-container": "#d5e3fc", "tertiary-container": "#0076d2", "error": "#ba1a1a",
                                            "on-primary-fixed": "#370e00", "background": "#faf8ff", "tertiary": "#005da8",
                                            "on-tertiary": "#ffffff", "tertiary-fixed-dim": "#a4c9ff", "inverse-surface": "#283044",
                                            "error-container": "#ffdad6", "tertiary-fixed": "#d4e3ff", "surface": "#faf8ff",
                                            "on-surface-variant": "#5a4138", "on-primary-fixed-variant": "#7f2b00", "secondary-fixed-dim": "#b9c7df",
                                            "inverse-primary": "#ffb599", "secondary": "#515f74", "primary-fixed-dim": "#ffb599",
                                            "surface-dim": "#d2d9f4", "on-surface": "#131b2e", "outline-variant": "#e2bfb2",
                                            "secondary-fixed": "#d5e3fc", "surface-variant": "#dae2fd", "on-error-container": "#93000a",
                                            "surface-container": "#eaedff", "surface-tint": "#a73a00", "outline": "#8e7166",
                                            "surface-container-lowest": "#ffffff", "on-primary": "#ffffff", "surface-bright": "#faf8ff",
                                            "surface-container-low": "#f2f3ff", "surface-container-high": "#e2e7ff", "on-secondary": "#ffffff",
                                            "on-secondary-container": "#57657a", "on-primary-container": "#fffbff", "surface-container-highest": "#dae2fd",
                                            "on-secondary-fixed-variant": "#3a485b", "on-background": "#131b2e", "primary": "#a33900",
                                            "primary-container": "#cc4900", "primary-fixed": "#ffdbce", "inverse-on-surface": "#eef0ff",
                                            "on-tertiary-container": "#fdfcff", "on-error": "#ffffff"
                                        },
                                        borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
                                        spacing: { gutter: "1.5rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "space-xl": "2.5rem", "space-md": "1rem", margin: "1.5rem", "space-xs": "0.25rem" },
                                        fontFamily: {
                                            "sans": ["Plus Jakarta Sans", "sans-serif"],
                                            "body-lg": ["Plus Jakarta Sans"], "headline-lg-mobile": ["Plus Jakarta Sans"], "headline-md": ["Plus Jakarta Sans"],
                                            "label-sm": ["Plus Jakarta Sans"], "title-lg": ["Plus Jakarta Sans"], "headline-sm": ["Plus Jakarta Sans"],
                                            "headline-lg": ["Plus Jakarta Sans"], "body-md": ["Plus Jakarta Sans"], "display-lg": ["Plus Jakarta Sans"],
                                            "display-lg-mobile": ["Plus Jakarta Sans"], "title-md": ["Plus Jakarta Sans"], "label-lg": ["Plus Jakarta Sans"]
                                        },
                                        fontSize: {
                                            "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
                                            "headline-lg-mobile": ["28px", { lineHeight: "36px", letterSpacing: "-0.015em", fontWeight: "700" }],
                                            "headline-md": ["28px", { lineHeight: "36px", letterSpacing: "-0.015em", fontWeight: "700" }],
                                            "label-sm": ["12px", { lineHeight: "16px", letterSpacing: "0.04em", fontWeight: "600" }],
                                            "title-lg": ["18px", { lineHeight: "26px", fontWeight: "600" }],
                                            "headline-sm": ["22px", { lineHeight: "30px", letterSpacing: "-0.01em", fontWeight: "600" }],
                                            "headline-lg": ["40px", { lineHeight: "48px", letterSpacing: "-0.02em", fontWeight: "700" }],
                                            "body-md": ["15px", { lineHeight: "24px", fontWeight: "400" }],
                                            "display-lg": ["56px", { lineHeight: "64px", letterSpacing: "-0.03em", fontWeight: "800" }],
                                            "display-lg-mobile": ["36px", { lineHeight: "44px", letterSpacing: "-0.02em", fontWeight: "800" }],
                                            "title-md": ["16px", { lineHeight: "24px", fontWeight: "600" }],
                                            "label-lg": ["14px", { lineHeight: "20px", letterSpacing: "0.01em", fontWeight: "600" }]
                                        }
                                    }
                                }
                            }
                        </script>
                    @endif
                HTML)
            )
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
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}