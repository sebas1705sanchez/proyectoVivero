<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos_control', function (Blueprint $table) {
            $table->id();
            $table->string('registro_ica')->unique();
            $table->string('nombre_producto');
            $table->unsignedInteger('frecuencia_aplicacion');
            $table->decimal('valor_producto', 10, 2);
            $table->enum('tipo_producto', ['plaga', 'fertilizante', 'hongo']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos_control');
    }
};
