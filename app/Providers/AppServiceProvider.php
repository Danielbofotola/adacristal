<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\DemandeReservation;
use App\Observers\DemandeReservationObserver;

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
        DemandeReservation::observe(DemandeReservationObserver::class);
    }
}
