<?php

namespace Database\Factories;

use App\Models\ProductoControl;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductoControl>
 */
class ProductoControlFactory extends Factory
{
    protected $model = ProductoControl::class;

    public function definition(): array
    {
        return [
            'registro_ica' => fake()->unique()->bothify('ICA-#######'),
            'nombre_producto' => fake()->words(2, true),
            'frecuencia_aplicacion' => fake()->randomElement([15, 30, 45]),
            'valor_producto' => fake()->randomFloat(2, 10000, 500000),
            'tipo_producto' => fake()->randomElement(['plaga', 'fertilizante', 'hongo']),
        ];
    }

    public function plaga(): static
    {
        return $this->state(fn () => [
            'tipo_producto' => 'plaga',
        ]);
    }

    public function fertilizante(): static
    {
        return $this->state(fn () => [
            'tipo_producto' => 'fertilizante',
        ]);
    }

    public function hongo(): static
    {
        return $this->state(fn () => [
            'tipo_producto' => 'hongo',
        ]);
    }
}
