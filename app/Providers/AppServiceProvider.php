<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Models\Proveedor;
use App\Models\Categoria;
use App\Models\Equipo;
use App\Models\Prestamo;
use App\Observers\AuditoriaObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        User::observe(AuditoriaObserver::class);
        Proveedor::observe(AuditoriaObserver::class);
        Categoria::observe(AuditoriaObserver::class);
        Equipo::observe(AuditoriaObserver::class);
        Prestamo::observe(AuditoriaObserver::class);
    }
}
