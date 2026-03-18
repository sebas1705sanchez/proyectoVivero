<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producto_control_fertilizantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_control_id')
                ->unique()
                ->constrained('productos_control')
                ->cascadeOnDelete();

            $table->date('fecha_ultima_aplicacion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('producto_control_fertilizantes');
    }
};
