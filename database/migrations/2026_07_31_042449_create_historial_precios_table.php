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
        Schema::create('historial_precios', function (Blueprint $table) {
            $table->id();
            
            // Referencia dinámica para saber si el precio cambió en una Medida o en un Servicio
            $table->enum('tipo_item', ['material_medida', 'servicio']);
            $table->unsignedBigInteger('item_id'); // ID de la tabla correspondiente
            
            $table->decimal('costo_anterior', 10, 2);
            $table->decimal('costo_nuevo', 10, 2);
            $table->foreignId('usuario_id')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamps(); // Registra la fecha exacta del salto de precio
            
            // Índice para hacer las búsquedas súper rápidas
            $table->index(['tipo_item', 'item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_precios');
    }
};
