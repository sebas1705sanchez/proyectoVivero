<?php

namespace Database\Factories;

use App\Models\ProductoControlFertilizante;
use App\Models\ProductoControl;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductoControlFertilizante>
 */
class ProductoControlFertilizanteFactory extends Factory
{
    protected $model = ProductoControlFertilizante::class;

    public function definition(): array
    {
        return [
            'producto_control_id' => ProductoControl::factory()->fertilizante(),
            'fecha_ultima_aplicacion' => fake()->date(),
        ];
    }
}
