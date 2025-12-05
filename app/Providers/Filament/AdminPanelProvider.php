<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\LegacyComponents\Widget;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Illuminate\Support\Collection;
use App\Filament\Pages\AccountSettings;
use Filament\Navigation\UserMenuItem;
use App\Filament\Pages\AppSettings;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\User as AppUser;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandLogo(fn() => view('filament.brand'))
            ->brandLogoHeight('3rem')
            ->favicon(asset('images/RSU.png'))
            ->login()
            ->userMenuItems([
                UserMenuItem::make()
                    ->label('Pengaturan Akun')
                    ->url(fn(): string => AccountSettings::getUrl())
                    ->icon('heroicon-o-cog-6-tooth'),
                UserMenuItem::make()
                    ->label('Peraturan Export')
                    ->url(fn(): string => AppSettings::getUrl())
                    ->icon('heroicon-o-cpu-chip')
                    ->visible(function (): bool {
                        $user = Auth::user();
                        if (!$user instanceof User) {
                            return false;
                        }
                        return $user->isSuperAdmin();
                    }),
            ])
            ->passwordReset()
            ->colors([
                'primary' => Color::Green,
            ])
            ->icons([
                'heroicon-o-rectangle-stack',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            // ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                \Filament\Pages\Dashboard::class,
                \App\Filament\Pages\ImportPerangkat::class,
                \App\Filament\Pages\PerangkatResume::class,
                AccountSettings::class,
                AppSettings::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                // Widgets\AccountWidget::class,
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
