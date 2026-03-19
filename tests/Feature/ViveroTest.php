<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Vivero;
use App\Models\Finca;
use Illuminate\Database\QueryException;

class ViveroTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_un_vivero(): void
    {
        $vivero = Vivero::factory()->create();

        $this->assertDatabaseHas('viveros', [
            'id' => $vivero->id,
            'codigo' => $vivero->codigo,
        ]);
    }

    public function test_un_vivero_pertenece_a_una_finca(): void
    {
        $finca = Finca::factory()->create();
        $vivero = Vivero::factory()->create(['finca_id' => $finca->id]);

        $this->assertTrue($vivero->finca->is($finca));
    }

    public function test_codigo_debe_ser_unico(): void
    {
        $codigo = 'VIV-1000';

        Vivero::factory()->create(['codigo' => $codigo]);

        $this->expectException(QueryException::class);

        Vivero::factory()->create(['codigo' => $codigo]);
    }
}
