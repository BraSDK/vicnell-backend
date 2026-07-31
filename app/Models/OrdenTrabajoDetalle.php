<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdenTrabajoDetalle extends Model
{
    protected $table = 'orden_trabajo_detalles';

    protected $fillable = [
        'orden_trabajo_id',
        'item_catalogo_id',
        'descripcion_item',
        'cantidad_pedida',
        'costo_unitario',
        'subtotal'
    ];

    public function ordenTrabajo(): BelongsTo
    {
        return $this->belongsTo(OrdenTrabajo::class, 'orden_trabajo_id');
    }

    public function itemCatalogo(): BelongsTo
    {
        return $this->belongsTo(ItemCatalogo::class, 'item_catalogo_id');
    }
}
