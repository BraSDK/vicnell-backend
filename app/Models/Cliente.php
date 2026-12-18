<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $fillable = [
        'razon_social', 'ruc', 'nombre_contacto', 'correo', 'telefono', 'direccion',
        'margen_1', 'margen_2', 'margen_3'
    ];

    protected function casts(): array
    {
        return [
            'margen_1' => 'float',
            'margen_2' => 'float',
            'margen_3' => 'float',
        ];
    }

    // AGREGA ESTA RELACIÓN:
    public function cotizaciones(): HasMany
    {
        return $this->hasMany(Cotizacion::class, 'cliente_id');
    }
}
