<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ItemCatalogo extends Model
{
    // 1. CORRECCIÓN DEL NOMBRE DE LA TABLA (Verifica en tu base de datos, suele ser así)
    protected $table = 'item_catalogos'; 
    
    protected $fillable = ['proveedor_id', 'nombre', 'tipo', 'unidad_medida', 'costo_base'];

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function cotizacionDetalles(): HasMany
    {
        return $this->hasMany(CotizacionDetalle::class, 'item_catalogo_id');
    }

    // 2. NUEVA RELACIÓN: Necesaria para el endpoint del Historial y el Observer
    public function historialPrecios(): HasMany
    {
        return $this->hasMany(HistorialPrecioCatalogo::class, 'item_catalogo_id');
    }
}