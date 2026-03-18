<?php

namespace Database\Factories;

use App\Models\Finca;
use App\Models\Productor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Finca>
 */
class FincaFactory extends Factory
{
    protected $model = Finca::class;

    public function definition(): array
    {
        return [
            'productor_id' => Productor::factory(),
            'numero_catastro' => 'CAT-' . fake()->unique()->numerify('######'),
            'municipio' => fake()->city(),
        ];
    }
}
