<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\ProductoControlHongo;
use App\Models\ProductoControl;
use Illuminate\Database\QueryException;

class ProductoControlHongoTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_detalle_de_hongo(): void
    {
        $detalle = ProductoControlHongo::factory()->create();

        $this->assertDatabaseHas('producto_control_hongos', [
            'id' => $detalle->id,
        ]);
    }

    public function test_pertenece_a_un_producto_control(): void
    {
        $producto = ProductoControl::factory()->hongo()->create();
        $detalle = ProductoControlHongo::factory()->create([
            'producto_control_id' => $producto->id,
        ]);

        $this->assertTrue($detalle->productoControl->is($producto));
    }

    public function test_exige_campos_obligatorios(): void
    {
        $producto = ProductoControl::factory()->hongo()->create();

        $this->expectException(QueryException::class);

        ProductoControlHongo::create([
            'producto_control_id' => $producto->id,
            'periodo_carencia' => null,
            'nombre_hongo' => null,
        ]);
    }
}
