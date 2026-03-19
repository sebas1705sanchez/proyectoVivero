<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Productor;
use App\Models\Finca;
use App\Models\Vivero;
use App\Models\Labor;
use App\Models\ProductoControl;
use Illuminate\Database\QueryException;

class RelacionesTest extends TestCase
{
    use RefreshDatabase;

    public function test_productor_finca_vivero_labor_se_relacionan_correctamente(): void
    {
        $productor = Productor::factory()->create();
        $finca = Finca::factory()->create(['productor_id' => $productor->id]);
        $vivero = Vivero::factory()->create(['finca_id' => $finca->id]);
        $producto = ProductoControl::factory()->create();
        $labor = Labor::factory()->create([
            'vivero_id' => $vivero->id,
            'producto_control_id' => $producto->id,
        ]);

        $this->assertTrue($finca->productor->is($productor));
        $this->assertTrue($vivero->finca->is($finca));
        $this->assertTrue($labor->vivero->is($vivero));
        $this->assertTrue($labor->productoControl->is($producto));
    }

    public function test_un_productor_puede_tener_varias_fincas(): void
    {
        $productor = Productor::factory()->create();
        Finca::factory(4)->create(['productor_id' => $productor->id]);

        $this->assertCount(4, $productor->fresh()->fincas);
    }

    public function test_una_finca_puede_tener_varios_viveros(): void
    {
        $finca = Finca::factory()->create();
        Vivero::factory(3)->create(['finca_id' => $finca->id]);

        $this->assertCount(3, $finca->fresh()->viveros);
    }

    public function test_un_vivero_puede_tener_varias_labores(): void
    {
        $vivero = Vivero::factory()->create();
        Labor::factory(5)->create(['vivero_id' => $vivero->id]);

        $this->assertCount(5, $vivero->fresh()->labores);
    }
}
