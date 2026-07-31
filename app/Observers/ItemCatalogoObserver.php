<?php

namespace App\Observers;

use App\Models\ItemCatalogo;
use App\Models\HistorialPrecioCatalogo;
use Illuminate\Support\Facades\Auth;

class ItemCatalogoObserver
{
    /**
     * Handle the ItemCatalogo "created" event.
     */
    public function created(ItemCatalogo $itemCatalogo): void
    {
        //
    }

    /**
     * Handle the ItemCatalogo "updated" event.
     */
    public function updated(ItemCatalogo $itemCatalogo): void
    {
        // Si el costo_base original es diferente al nuevo costo_base que se está guardando
        if ($itemCatalogo->isDirty('costo_base')) {
            HistorialPrecioCatalogo::create([
                'item_catalogo_id' => $itemCatalogo->getKey(),
                'costo_anterior'   => $itemCatalogo->getOriginal('costo_base'),
                'costo_nuevo'      => $itemCatalogo->costo_base,
                'usuario_id'       => Auth::id(), // <-- 2. Usamos Auth::id() en lugar del helper
            ]);
        }
    }

    /**
     * Handle the ItemCatalogo "deleted" event.
     */
    public function deleted(ItemCatalogo $itemCatalogo): void
    {
        //
    }

    /**
     * Handle the ItemCatalogo "restored" event.
     */
    public function restored(ItemCatalogo $itemCatalogo): void
    {
        //
    }

    /**
     * Handle the ItemCatalogo "force deleted" event.
     */
    public function forceDeleted(ItemCatalogo $itemCatalogo): void
    {
        //
    }
}
