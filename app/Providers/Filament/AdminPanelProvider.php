<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use Filament\Enums\UserMenuPosition;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Mina\AnalyzeWebsite\AnalyzeWebsitePlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandLogo(fn () => view('components.brand-logo'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('images/favicon-64.png'))
            ->brandName('DKPP Kota Jayapura')
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString("<script>document.title = 'DKPP Kota Jayapura';</script>"),
            )
            ->sidebarWidth('16rem')
            ->login(Login::class)
            ->passwordReset()
            ->colors([
                'primary' => [
                    50 => '#eef5f1',
                    100 => '#d6e6dd',
                    200 => '#adcbbd',
                    300 => '#7eab96',
                    400 => '#4e866d',
                    500 => '#05130c', // Warna utama tombol
                    600 => '#05130c', // Warna utama tombol & aksen
                    700 => '#040f0a',
                    800 => '#030b07',
                    900 => '#020805',
                    950 => '#010403',
                ],
            ])
            ->font('lora')
            ->sidebarCollapsibleOnDesktop()
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->darkMode(false)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->topbar(false)
            ->userMenu(position: UserMenuPosition::Sidebar)
            ->profile()
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->plugin(AnalyzeWebsitePlugin::make())
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
