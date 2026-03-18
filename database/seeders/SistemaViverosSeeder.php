<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Finca;
use App\Models\Labor;
use App\Models\ProductoControl;
use App\Models\ProductoControlFertilizante;
use App\Models\ProductoControlHongo;
use App\Models\ProductoControlPlaga;
use App\Models\Productor;
use App\Models\Vivero;

class SistemaViverosSeeder extends Seeder
{
    public function run(): void
    {
        Productor::factory(5)->create()->each(function ($productor) {
            Finca::factory(2)->create([
                'productor_id' => $productor->id,
            ])->each(function ($finca) {
                Vivero::factory(2)->create([
                    'finca_id' => $finca->id,
                ])->each(function ($vivero) {
                    $productoPlaga = ProductoControl::factory()->plaga()->create();
                    ProductoControlPlaga::factory()->create([
                        'producto_control_id' => $productoPlaga->id,
                    ]);

                    $productoFertilizante = ProductoControl::factory()->fertilizante()->create();
                    ProductoControlFertilizante::factory()->create([
                        'producto_control_id' => $productoFertilizante->id,
                    ]);

                    $productoHongo = ProductoControl::factory()->hongo()->create();
                    ProductoControlHongo::factory()->create([
                        'producto_control_id' => $productoHongo->id,
                    ]);

                    Labor::factory()->create([
                        'vivero_id' => $vivero->id,
                        'producto_control_id' => $productoPlaga->id,
                    ]);

                    Labor::factory()->create([
                        'vivero_id' => $vivero->id,
                        'producto_control_id' => $productoFertilizante->id,
                    ]);

                    Labor::factory()->create([
                        'vivero_id' => $vivero->id,
                        'producto_control_id' => $productoHongo->id,
                    ]);
                });
            });
        });
    }
}
