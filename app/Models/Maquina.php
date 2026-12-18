<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Maquina extends Model
{
    protected $table = 'maquinas';

    protected $fillable = [
        'proveedor_id',
        'nombre',
        'formato_max_ancho',
        'formato_max_alto',
        'costo_por_millar',
        'requiere_placas',
    ];

    protected function casts(): array
    {
        return [
            'requiere_placas' => 'boolean',
            'formato_max_ancho' => 'decimal:2',
            'formato_max_alto' => 'decimal:2',
            'costo_por_millar' => 'decimal:2',
        ];
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function placas(): HasMany
    {
        return $this->hasMany(MaquinaPlaca::class, 'maquina_id');
    }   
}