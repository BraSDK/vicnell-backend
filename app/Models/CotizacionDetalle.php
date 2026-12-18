<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class CotizacionDetalle extends Model
{
    
    protected $table = 'cotizacion_detalles';

    protected $fillable = [
        'cotizacion_id','tipo_item','item_id',
        'descripcion_elemento','cantidad',
        'costo_unitario_proveedor',
        'subtotal_proveedor',
        'pdf_corte_personalizado',
        'formato', 'material', 'impresion', 
        'acabados', 'unidad_medida',
    ];

    public function cotizacion(): BelongsTo
    {
        return $this->belongsTo(Cotizacion::class, 'cotizacion_id');
    }

    public function itemCatalogo(): BelongsTo
    {
        return $this->belongsTo(ItemCatalogo::class, 'item_catalogo_id');
    }

    public function item(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'tipo_item', 'item_id');
    }
}
