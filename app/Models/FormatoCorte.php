<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormatoCorte extends Model
{
    protected $table = 'formatos_corte';

    protected $fillable = [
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
}