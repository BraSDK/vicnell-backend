<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class OrdenTrabajoDetalle extends Model
{
    protected $table = 'orden_trabajo_detalles';

    protected $fillable = [
        'orden_trabajo_id',
        'tipo_item',        // <-- NUEVO
        'item_id',          // <-- NUEVO
        'descripcion_item',
        'cantidad_pedida',
        'costo_unitario',
        'subtotal'
    ];

    public function ordenTrabajo(): BelongsTo
    {
        return $this->belongsTo(OrdenTrabajo::class, 'orden_trabajo_id');
    }

    // Relación polimórfica para saber si es un Servicio o un Material
    public function item(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'tipo_item', 'item_id');
    }
}
