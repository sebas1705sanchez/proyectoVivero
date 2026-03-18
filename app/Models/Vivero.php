<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\models\Finca;
use App\models\Labor;

class Vivero extends Model
{
    /** @use HasFactory<\Database\Factories\ViveroFactory> */
    use HasFactory;

    protected $fillable = [
        'finca_id',
        'codigo',
        'tipo_cultivo',
    ];

    public function finca()
    {
        return $this->belongsTo(Finca::class);
    }

    public function labores()
    {
        return $this->hasMany(Labor::class);
    }
}
