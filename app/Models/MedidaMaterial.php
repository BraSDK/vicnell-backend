<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class MedidaMaterial extends Model
{
    protected $table = 'medidas_materiales';
    protected $fillable = [
        'material_id',
        'proveedor_id',
        'ancho_cm',         // <-- NUEVO
        'alto_cm',          // <-- NUEVO
        'maquina_id',       // <-- NUEVO
        'pdf_corte_base',   // <-- NUEVO
        'unidad_medida',
        'costo_base'
    ];
    
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'material_id');
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function maquina(): BelongsTo
    {
        return $this->belongsTo(Maquina::class, 'maquina_id');
    }

    // Relación Polimórfica: Permite a esta medida tener muchos historiales
    public function historialPrecios(): MorphMany
    {
        return $this->morphMany(HistorialPrecio::class, 'item', 'tipo_item', 'item_id');
    }
}
