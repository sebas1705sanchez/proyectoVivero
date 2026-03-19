<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\ProductoControlFertilizante;
use App\Models\ProductoControl;
use Illuminate\Database\QueryException;

class ProductoControlFertilizanteTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_detalle_de_fertilizante(): void
    {
        $detalle = ProductoControlFertilizante::factory()->create();

        $this->assertDatabaseHas('producto_control_fertilizantes', [
            'id' => $detalle->id,
        ]);
    }

    public function test_pertenece_a_un_producto_control(): void
    {
        $producto = ProductoControl::factory()->fertilizante()->create();
        $detalle = ProductoControlFertilizante::factory()->create([
            'producto_control_id' => $producto->id,
        ]);

        $this->assertTrue($detalle->productoControl->is($producto));
    }

    public function test_exige_fecha_ultima_aplicacion(): void
    {
        $producto = ProductoControl::factory()->fertilizante()->create();

        $this->expectException(QueryException::class);

        ProductoControlFertilizante::create([
            'producto_control_id' => $producto->id,
            'fecha_ultima_aplicacion' => null,
        ]);
    }
}
