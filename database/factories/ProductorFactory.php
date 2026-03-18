<?php

namespace Database\Factories;

use App\Models\Productor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Productor>
 */
class ProductorFactory extends Factory
{
    protected $model = Productor::class;

    public function definition(): array
    {
        return [
            'documento_identidad' => fake()->unique()->numerify('##########'),
            'nombre' => fake()->firstName(),
            'apellido' => fake()->lastName(),
            'telefono' => fake()->numerify('3#########'),
            'correo' => fake()->unique()->safeEmail(),
        ];
    }
}
