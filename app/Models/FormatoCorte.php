<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class FormatoCorte extends Model
{
    protected $table = 'formatos_corte';

    protected $fillable = [
        'proveedor_id',
        'material_id',
        'servicio_id',
        'nombre',
        'tipo',
        'ancho',
        'alto',
    ];

    protected function casts(): array
    {
        return [
            'ancho' => 'float',
            'alto' => 'float',
        ];
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class, 'servicio_id');
    }

    public function precios(): HasMany
    {
        return $this->hasMany(FormatoCortePrecio::class, 'formato_corte_id');
    }
}