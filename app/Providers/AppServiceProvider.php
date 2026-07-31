<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ItemCatalogo;
use App\Observers\ItemCatalogoObserver;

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
        ItemCatalogo::observe(ItemCatalogoObserver::class);
    }
}
