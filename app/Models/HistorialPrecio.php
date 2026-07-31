<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class HistorialPrecio extends Model
{
    protected $table = 'historial_precios';
    protected $fillable = ['tipo_item', 'item_id', 'costo_anterior', 'costo_nuevo', 'usuario_id'];

    // Magia de Laravel: Este método sabe si buscar en 'medidas_materiales' o 'servicios'
    public function item(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'tipo_item', 'item_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
