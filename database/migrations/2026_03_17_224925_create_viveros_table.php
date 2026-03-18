<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('viveros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finca_id')
                ->constrained('fincas')
                ->cascadeOnDelete();

            $table->string('codigo')->unique();
            $table->string('tipo_cultivo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('viveros');
    }
};
