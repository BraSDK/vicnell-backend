<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Servicio extends Model
{
    protected $table = 'servicios';
    protected $fillable = ['proveedor_id', 'nombre', 'unidad_medida', 'costo_base'];

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    // Relación Polimórfica: Permite a este servicio tener muchos historiales
    public function historialPrecios(): MorphMany
    {
        return $this->morphMany(HistorialPrecio::class, 'item', 'tipo_item', 'item_id');
    }
}
