<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialPrecioCatalogo extends Model
{
    protected $table = "historial_precios_catalogo";

    protected $fillable = [
        'item_catalogo_id',
        'costo_anterior',
        'costo_nuevo',
        'usuario_id'
    ];

    public function itemCatalogo(): BelongsTo
    {
        return $this->belongsTo(ItemCatalogo::class, 'item_catalogo_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
