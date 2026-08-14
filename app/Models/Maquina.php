<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'costo_por_placa'
    ];

    // Relación vital para que el OrdenTrabajoService encuentre al proveedor
    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }
}