<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Productor;
use App\Models\Finca;
use Illuminate\Database\QueryException;

class ProductorTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_un_productor(): void
    {
        $productor = Productor::factory()->create();

        $this->assertDatabaseHas('productores', [
            'id' => $productor->id,
            'documento_identidad' => $productor->documento_identidad,
        ]);
    }

    public function test_exige_campos_obligatorios(): void
    {
        $this->expectException(QueryException::class);

        Productor::create([
            'documento_identidad' => null,
            'nombre' => null,
            'apellido' => null,
            'telefono' => null,
            'correo' => null,
        ]);
    }

    public function test_un_productor_tiene_muchas_fincas(): void
    {
        $productor = Productor::factory()->create();
        Finca::factory(3)->create(['productor_id' => $productor->id]);

        $this->assertCount(3, $productor->fresh()->fincas);
    }
}
