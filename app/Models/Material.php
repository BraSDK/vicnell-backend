<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    protected $table = 'materiales';
    protected $fillable = ['tipo_material_id', 'nombre'];

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoMaterial::class, 'tipo_material_id');
    }

    public function medidas(): HasMany
    {
        return $this->hasMany(MedidaMaterial::class, 'material_id');
    }
}
