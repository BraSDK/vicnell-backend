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
        'tipo_item',
        'item_id',
        'descripcion_item',
        'cantidad_pedida',
        'costo_unitario',
        'subtotal',
        'estado_entrega',
        'fecha_entrega',
    ];

    protected $casts = [
        'fecha_entrega' => 'datetime',
    ];

    public function ordenTrabajo(): BelongsTo
    {
        return $this->belongsTo(OrdenTrabajo::class, 'orden_trabajo_id');
    }

    public function item(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'tipo_item', 'item_id');
    }
}