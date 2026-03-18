<?php

namespace Database\Factories;

use App\Models\ProductoControlHongo;
use App\Models\ProductoControl;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductoControlHongo>
 */
class ProductoControlHongoFactory extends Factory
{
    protected $model = ProductoControlHongo::class;

    public function definition(): array
    {
        return [
            'producto_control_id' => ProductoControl::factory()->hongo(),
            'periodo_carencia' => fake()->numberBetween(1, 60),
            'nombre_hongo' => fake()->randomElement([
                'Roya',
                'Mildiu',
                'Fusarium',
                'Botrytis',
            ]),
        ];
    }
}
