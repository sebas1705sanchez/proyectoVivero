<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Vivero;
use App\Models\ProductoControl;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Labor extends Model
{
    /** @use HasFactory<\Database\Factories\LaborFactory> */
    use HasFactory;

    protected $table = 'labores';

    protected $fillable = [
        'vivero_id',
        'producto_control_id',
        'fecha_realizacion',
        'descripcion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_realizacion' => 'date',
        ];
    }

    public function vivero(): BelongsTo
    {
        return $this->belongsTo(Vivero::class);
    }

    public function productoControl(): BelongsTo
    {
        return $this->belongsTo(ProductoControl::class);
    }
}
