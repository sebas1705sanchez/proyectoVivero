<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\models\Productor;
use App\models\Vivero;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Finca extends Model
{
    /** @use HasFactory<\Database\Factories\FincaFactory> */
    use HasFactory;

    protected $fillable = [
        'productor_id',
        'numero_catastro',
        'municipio',
    ];

    public function productor()
    {
        return $this->belongsTo(Productor::class);
    }

    public function viveros()
    {
        return $this->hasMany(Vivero::class);
    }
}
