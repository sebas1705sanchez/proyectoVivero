<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Finca;
use App\Models\Productor;
use Illuminate\Database\QueryException;

class FincaTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_una_finca(): void
    {
        $finca = Finca::factory()->create();

        $this->assertDatabaseHas('fincas', [
            'id' => $finca->id,
            'numero_catastro' => $finca->numero_catastro,
        ]);
    }

    public function test_una_finca_pertenece_a_un_productor(): void
    {
        $productor = Productor::factory()->create();
        $finca = Finca::factory()->create(['productor_id' => $productor->id]);

        $this->assertTrue($finca->productor->is($productor));
    }

    public function test_numero_catastro_debe_ser_unico(): void
    {
        $catastro = 'CAT-000001';

        Finca::factory()->create(['numero_catastro' => $catastro]);

        $this->expectException(QueryException::class);

        Finca::factory()->create(['numero_catastro' => $catastro]);
    }
}
