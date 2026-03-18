<?php

namespace Database\Factories;

use App\Models\Labor;
use App\Models\Vivero;
use App\Models\ProductoControl;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Labor>
 */
class LaborFactory extends Factory
{
    protected $model = Labor::class;

    public function definition(): array
    {
        return [
            'vivero_id' => Vivero::factory(),
            'producto_control_id' => ProductoControl::factory(),
            'fecha_realizacion' => fake()->date(),
            'descripcion' => fake()->sentence(),
        ];
    }
}
