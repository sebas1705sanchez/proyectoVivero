<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\ProductoControl;
use App\Models\Labor;
use Illuminate\Database\QueryException;

class ProductoControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_un_producto_control(): void
    {
        $producto = ProductoControl::factory()->create();

        $this->assertDatabaseHas('productos_control', [
            'id' => $producto->id,
            'registro_ica' => $producto->registro_ica,
        ]);
    }

    public function test_exige_campos_obligatorios(): void
    {
        $this->expectException(QueryException::class);

        ProductoControl::create([
            'registro_ica' => null,
            'nombre_producto' => null,
            'frecuencia_aplicacion' => null,
            'valor_producto' => null,
            'tipo_producto' => null,
        ]);
    }

    public function test_un_producto_control_tiene_muchas_labores(): void
    {
        $producto = ProductoControl::factory()->create();
        Labor::factory(2)->create(['producto_control_id' => $producto->id]);

        $this->assertCount(2, $producto->fresh()->labores);
    }
}
