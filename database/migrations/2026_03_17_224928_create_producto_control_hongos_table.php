<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producto_control_hongos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_control_id')
                ->unique()
                ->constrained('productos_control')
                ->cascadeOnDelete();

            $table->unsignedInteger('periodo_carencia');
            $table->string('nombre_hongo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_control_hongos');
    }
};
