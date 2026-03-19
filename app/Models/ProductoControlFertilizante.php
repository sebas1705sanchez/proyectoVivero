<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProductoControl;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductoControlFertilizante extends Model
{
    /** @use HasFactory<\Database\Factories\ProductoControlFertilizanteFactory> */
    use HasFactory;

    protected $fillable = [
        'producto_control_id',
        'fecha_ultima_aplicacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_ultima_aplicacion' => 'date',
        ];
    }

    public function productoControl(): BelongsTo
    {
        return $this->belongsTo(ProductoControl::class);
    }
}
