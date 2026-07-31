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
        Schema::create('item_catalogos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proveedor_id')->constrained('proveedores')->onDelete('cascade');
            $table->string('nombre'); // Ej: Couche Adhesivo, Impresión Full Color, Encolado
            $table->enum('tipo', ['material', 'servicio']); // Para saber si te dan el insumo o es mano de obra/maquila
            $table->string('unidad_medida'); // Ej: Millar, Ciento, Unidad, Plancha
            $table->decimal('costo_base', 10, 2); // Lo que te cobra el proveedor antes de tus márgenes
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_catalogos');
    }
};
