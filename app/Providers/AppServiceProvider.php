<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use JeroenNoten\LaravelAdminLte\Events\BuildingMenu;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();

        config([
            'adminlte.title' => 'Hotel El Emperador',
            'adminlte.logo' => '<b>EL EMPERADOR</b>',
            'adminlte.logo_img' => null,
            'adminlte.dashboard_url' => 'dashboard',
            'adminlte.login_url' => 'login',
            'adminlte.logout_url' => 'logout',
            'adminlte.logout_method' => 'POST',
            'adminlte.register_url' => null,
            'adminlte.password_reset_url' => null,
            'adminlte.usermenu_enabled' => true,
            'adminlte.usermenu_image' => false,
            'adminlte.google_fonts.allowed' => false,
            'adminlte.assets.mode' => 'local',
            'adminlte.assets.cdn_fallback' => true,
            'adminlte.menu' => [],
        ]);

        Event::listen(BuildingMenu::class, function (BuildingMenu $event): void {
            $event->menu->add(['header' => 'OPERACIÓN']);
            $event->menu->add([
                'text' => 'Dashboard',
                'route' => 'dashboard',
                'icon' => 'bi bi-speedometer2',
            ]);
            $event->menu->add([
                'text' => 'Rack de Habitaciones',
                'route' => 'rooms.index',
                'icon' => 'bi bi-grid-3x3-gap',
            ]);
            $event->menu->add([
                'text' => 'Reservas',
                'route' => 'reservations.index',
                'icon' => 'bi bi-calendar-check',
            ]);
            $event->menu->add([
                'text' => 'Huéspedes',
                'route' => 'guests.index',
                'icon' => 'bi bi-person-lines-fill',
            ]);
            $event->menu->add([
                'text' => 'Pagos y Caja',
                'route' => 'payments.index',
                'icon' => 'bi bi-receipt',
            ]);

            if (auth()->check() && auth()->user()->role === 'administrador') {
                $event->menu->add(['header' => 'ADMINISTRACIÓN']);
                $event->menu->add([
                    'text' => 'Empleados',
                    'route' => 'empleados.index',
                    'icon' => 'bi bi-person-badge',
                ]);
            }
        });
    }
}