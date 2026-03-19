<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Labor;
use App\Models\Vivero;
use App\Models\ProductoControl;
use Illuminate\Database\QueryException;

class LaborTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_una_labor(): void
    {
        $labor = Labor::factory()->create();

        $this->assertDatabaseHas('labores', [
            'id' => $labor->id,
            'descripcion' => $labor->descripcion,
        ]);
    }

    public function test_una_labor_pertenece_a_un_vivero(): void
    {
        $vivero = Vivero::factory()->create();
        $labor = Labor::factory()->create(['vivero_id' => $vivero->id]);

        $this->assertTrue($labor->vivero->is($vivero));
    }

    public function test_una_labor_pertenece_a_un_producto_control(): void
    {
        $producto = ProductoControl::factory()->create();
        $labor = Labor::factory()->create(['producto_control_id' => $producto->id]);

        $this->assertTrue($labor->productoControl->is($producto));
    }
}
