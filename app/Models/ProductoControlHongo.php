<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProductoControl;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductoControlHongo extends Model
{
    /** @use HasFactory<\Database\Factories\ProductoControlHongoFactory> */
    use HasFactory;

    protected $fillable = [
        'producto_control_id',
        'periodo_carencia',
        'nombre_hongo',
    ];

    public function productoControl(): BelongsTo
    {
        return $this->belongsTo(ProductoControl::class);
    }
}
