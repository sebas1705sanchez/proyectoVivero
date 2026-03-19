<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\models\Finca;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Productor extends Model
{
    /** @use HasFactory<\Database\Factories\ProductorFactory> */
    use HasFactory;

    protected $table = 'productores';

    protected $fillable = [
        'documento_identidad',
        'nombre',
        'apellido',
        'telefono',
        'correo',
    ];

    public function fincas()
    {
        return $this->hasMany(Finca::class);
    }
}
