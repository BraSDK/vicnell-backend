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
        Schema::create('cotizacion_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cotizacion_id')->constrained('cotizaciones')->onDelete('cascade');
            
            // Reemplazamos item_catalogo_id por estos dos campos:
            $table->enum('tipo_item', ['medida_material', 'servicio']);
            $table->unsignedBigInteger('item_id')->nullable(); 
            
            // Esta "fotografía" de datos permite que el historial y la duplicación funcionen perfecto
            $table->string('descripcion_elemento');
            $table->integer('cantidad');
            $table->decimal('costo_unitario_proveedor', 10, 2);
            $table->decimal('subtotal_proveedor', 10, 2);
            $table->timestamps();
            
            // Índice para optimizar búsquedas si en el futuro quieres saber "En cuántas cotizaciones usé este material"
            $table->index(['tipo_item', 'item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizacion_detalles');
    }
};
