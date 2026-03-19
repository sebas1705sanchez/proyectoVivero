<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\ProductoControlPlaga;
use App\Models\ProductoControl;
use Illuminate\Database\QueryException;

class ProductoControlPlagaTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_detalle_de_plaga(): void
    {
        $detalle = ProductoControlPlaga::factory()->create();

        $this->assertDatabaseHas('producto_control_plagas', [
            'id' => $detalle->id,
        ]);
    }

    public function test_pertenece_a_un_producto_control(): void
    {
        $producto = ProductoControl::factory()->plaga()->create();
        $detalle = ProductoControlPlaga::factory()->create([
            'producto_control_id' => $producto->id,
        ]);

        $this->assertTrue($detalle->productoControl->is($producto));
    }

    public function test_exige_periodo_de_carencia(): void
    {
        $producto = ProductoControl::factory()->plaga()->create();

        $this->expectException(QueryException::class);

        ProductoControlPlaga::create([
            'producto_control_id' => $producto->id,
            'periodo_carencia' => null,
        ]);
    }
}
