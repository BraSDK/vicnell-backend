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
        Schema::create('orden_trabajo_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_trabajo_id')->constrained('orden_trabajos')->onDelete('cascade');
        
            // CORRECCIÓN: Usamos el patrón polimórfico que armamos para la cotización
            $table->enum('tipo_item', ['medida_material', 'servicio']);
            $table->unsignedBigInteger('item_id');
            
            $table->string('descripcion_item'); 
            $table->integer('cantidad_pedida');
            $table->decimal('costo_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orden_trabajo_detalles');
    }
};
