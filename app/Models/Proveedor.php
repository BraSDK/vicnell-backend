<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    protected $table = 'proveedores';

    protected $fillable = [
        'razon_social',
        'ruc',
        'nombre_contacto',
        'correo',
        'telefono',
        'dias_promedio_entrega',
        'tipo_proveedor',
    ];

    public function itemsCatalogo(): HasMany
    {
        return $this->hasMany(ItemCatalogo::class, 'proveedor_id');
    }

    public function formatosCorte(): HasMany
    {
        return $this->hasMany(FormatoCorte::class, 'proveedor_id');
    }
}
