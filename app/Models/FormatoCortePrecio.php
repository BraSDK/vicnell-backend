<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FormatoCortePrecio extends Model
{
    protected $table = 'formato_corte_precios';

    protected $fillable = [
        'formato_corte_id',
        'unidad_medida',
        'cantidad',
        'precio',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'float',
            'precio' => 'float',
        ];
    }

    public function formatoCorte(): BelongsTo
    {
        return $this->belongsTo(FormatoCorte::class, 'formato_corte_id');
    }
}
