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
        Schema::create('orden_trabajos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cotizacion_id')->constrained('cotizaciones')->onDelete('cascade');
            
            // APUNTAMOS EXACTAMENTE A TU TABLA 'proveedores'
            $table->foreignId('proveedor_id')->constrained('proveedores')->onDelete('cascade'); 
            
            $table->string('codigo_ot')->unique(); // Ej: OT-2026-0001
            $table->enum('estado_compra', ['pendiente', 'pagado', 'cancelado'])->default('pendiente');
            $table->decimal('total_costo_ot', 10, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orden_trabajos');
    }
};
