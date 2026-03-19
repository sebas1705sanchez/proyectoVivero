<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\models\ProductoControl;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductoControlPlaga extends Model
{
    /** @use HasFactory<\Database\Factories\ProductoControlPlagaFactory> */
    use HasFactory;

    protected $fillable = [
        'producto_control_id',
        'periodo_carencia',
    ];

    public function productoControl(): BelongsTo
    {
        return $this->belongsTo(ProductoControl::class);
    }
}
