<?php

namespace App\Providers\Filament;

use App\Filament\Pages\LaporanKas;
use App\Filament\Widgets\GrafikTransaksi;
use App\Filament\Widgets\StatsKeuangan;
use App\Filament\Widgets\WelcomeOverview;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Filament\Pages\LaporanJurnal;
use App\Filament\Pages\BukuBesar;
use App\Filament\Pages\LabaRugi;
use App\Filament\Widgets\TransaksiTerbaru;
use App\filament\Widgets\InsightKeuangan;
use App\Filament\Widgets\QuickActions;
use App\Filament\Widgets\TopPengeluaran;
use App\Filament\Pages\Auth\Login;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->colors([
                'primary' => Color::Emerald,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
                LaporanKas::class,
                LaporanJurnal::class,
                BukuBesar::class,
                LabaRugi::class,
            ])
            ->widgets([
                WelcomeOverview::class,
                StatsKeuangan::class,
                InsightKeuangan::class,
                QuickActions::class,
                GrafikTransaksi::class,
                TransaksiTerbaru::class,
                TopPengeluaran::class,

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
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
