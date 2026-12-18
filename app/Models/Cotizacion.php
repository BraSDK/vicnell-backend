<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cotizacion extends Model
{
    protected $table = 'cotizaciones';
    
    protected $fillable = [
        'codigo_cotizacion', 'cliente_id', 'usuario_id', 'tiempo_entrega_dias', 
        'incluye_igv', 'estado', 'margen_aplicado', 'archivo_pdf','total_costo_base', 
        'porcentaje_margen_1', 'total_margen_1', 
        'porcentaje_margen_2', 'total_margen_2', 
        'porcentaje_margen_3', 'total_margen_3',
        'forma_pago',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(CotizacionDetalle::class, 'cotizacion_id');
    }

    public function ordenesTrabajo(): HasMany
    {
        return $this->hasMany(OrdenTrabajo::class, 'cotizacion_id');
    }
}
