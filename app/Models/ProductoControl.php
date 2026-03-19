<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\models\Labor;
use App\models\ProductoControlFertilizante;
use App\models\ProductoControlHongo;
use App\models\ProductoControlPlaga;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductoControl extends Model
{
    /** @use HasFactory<\Database\Factories\ProductoControlFactory> */
    use HasFactory;

    protected $table = 'productos_control';

    protected $fillable = [
        'registro_ica',
        'nombre_producto',
        'frecuencia_aplicacion',
        'valor_producto',
        'tipo_producto',
    ];

    protected function casts(): array
    {
        return [
            'valor_producto' => 'decimal:2',
        ];
    }

    public function labores(): HasMany
    {
        return $this->hasMany(Labor::class);
    }

    public function plaga(): HasOne
    {
        return $this->hasOne(ProductoControlPlaga::class);
    }

    public function fertilizante(): HasOne
    {
        return $this->hasOne(ProductoControlFertilizante::class);
    }

    public function hongo(): HasOne
    {
        return $this->hasOne(ProductoControlHongo::class);
    }
}
