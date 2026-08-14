<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ItemCatalogo;
use App\Observers\ItemCatalogoObserver;
use Illuminate\Database\Eloquent\Relations\Relation;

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
        Relation::morphMap([
            'medida_material' => 'App\Models\MedidaMaterial',  // <-- Ajusta si tu modelo se llama MedidaMaterial
            'servicio'        => 'App\Models\Servicio',  // <-- Ajusta si tu modelo tiene otro nombre
            'maquina'         => 'App\Models\Maquina',
        ]);
    }
}
