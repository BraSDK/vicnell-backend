<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaquinaPlaca extends Model
{
    protected $table = 'maquina_placas';

    protected $fillable = [
        'maquina_id',
        'tipo',
        'costo',
    ];

    protected function casts(): array
    {
        return [
            'costo' => 'decimal:2',
        ];
    }

    public function maquina(): BelongsTo
    {
        return $this->belongsTo(Maquina::class, 'maquina_id');
    }
}