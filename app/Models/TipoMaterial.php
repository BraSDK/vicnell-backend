<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoMaterial extends Model
{
    protected $table = 'tipos_materiales';
    protected $fillable = ['nombre'];

    public function materiales(): HasMany
    {
        return $this->hasMany(Material::class, 'tipo_material_id');
    }
}
