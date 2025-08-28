<?php

namespace App\Providers\Filament;

use Filament\Pages;
use Filament\Panel;
use Filament\Widgets;
use Filament\PanelProvider;
use App\Filament\Pages\Auth\Login;
use Filament\Support\Colors\Color;
use App\Http\Middleware\VerifyActiveUser;
use App\Filament\Pages\Auth\CustomProfile;
use Filament\Http\Middleware\Authenticate;
use App\Filament\Pages\Auth\CustomRegister;
use Filament\FontProviders\GoogleFontProvider;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Filament\Http\Middleware\AuthenticateSession;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use pxlrbt\FilamentEnvironmentIndicator\EnvironmentIndicatorPlugin;
use Tapp\FilamentAuthenticationLog\FilamentAuthenticationLogPlugin;
use TomatoPHP\FilamentLanguageSwitcher\FilamentLanguageSwitcherPlugin;
use DutchCodingCompany\FilamentDeveloperLogins\FilamentDeveloperLoginsPlugin;
use Althinect\FilamentSpatieRolesPermissions\FilamentSpatieRolesPermissionsPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->spa()
            ->id('admin')
            ->path('admin')

            ->login(Login::class)
            ->registration(CustomRegister::class)
            ->profile(CustomProfile::class)
            ->sidebarCollapsibleOnDesktop()

            ->colors([
                'primary' => Color::Indigo,
                'secondary' => Color::Yellow,
                'gray' => Color::Slate,
                'success' => Color::Green,
                'danger' => Color::Red,
                'info' => Color::Sky,
            ])
            ->font(
                'Noto Sans Arabic',
                'https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@100..900&display=swap',
                GoogleFontProvider::class
            )
            // ->viteTheme('resources/css/filament/admin/theme.css')

            ->brandLogo(asset(config('app.default.logo')))
            ->favicon(asset(config('app.default.favicon')))
            ->brandLogoHeight('3.5rem')

            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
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

            ->authMiddleware([
                Authenticate::class,
                VerifyActiveUser::class,
            ], isPersistent: true)

            ->plugins([
                FilamentLanguageSwitcherPlugin::make(),
                FilamentSpatieRolesPermissionsPlugin::make(),
                FilamentAuthenticationLogPlugin::make(),

                EnvironmentIndicatorPlugin::make()
                    ->showBorder(false)
                    ->visible(fn () => auth()->user()?->isSuper()),

                FilamentDeveloperLoginsPlugin::make()
                    ->enabled(! app()->environment('production'))
                    ->users([
                        'Matouk' => 'matouk@admin.com',
                        'Admin' => 'admin@admin.com',
                        'Agent' => 'agent@agent.com',
                        'User' => 'user@user.com',
                    ]),
            ]);
    }
}
