<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('formatos_corte', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ej: "Folder A4 c/ bolsillo", "Pliego Couche"
            $table->enum('tipo', ['pliego', 'corte'])->default('corte');
            $table->decimal('ancho', 8, 2);
            $table->decimal('alto', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formatos_corte');
    }
};
