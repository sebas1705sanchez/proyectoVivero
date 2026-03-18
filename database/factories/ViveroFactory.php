<?php

namespace Database\Factories;

use App\Models\Vivero;
use App\Models\Finca;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vivero>
 */
class ViveroFactory extends Factory
{
    protected $model = Vivero::class;

    public function definition(): array
    {
        return [
            'finca_id' => Finca::factory(),
            'codigo' => fake()->unique()->bothify('VIV-####'),
            'tipo_cultivo' => fake()->randomElement([
                'Café',
                'Tomate',
                'Lechuga',
                'Fresa',
                'Aguacate',
            ]),
        ];
    }
}
