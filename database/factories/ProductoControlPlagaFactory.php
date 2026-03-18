<?php

namespace Database\Factories;

use App\Models\ProductoControlPlaga;
use App\Models\ProductoControl;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductoControlPlaga>
 */
class ProductoControlPlagaFactory extends Factory
{
    protected $model = ProductoControlPlaga::class;

    public function definition(): array
    {
        return [
            'producto_control_id' => ProductoControl::factory()->plaga(),
            'periodo_carencia' => fake()->numberBetween(1, 60),
        ];
    }
}
