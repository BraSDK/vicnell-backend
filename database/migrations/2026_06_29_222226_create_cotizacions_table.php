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
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_cotizacion')->unique();
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->foreignId('usuario_id')->nullable()->constrained('users')->onDelete('set null');
            $table->integer('tiempo_entrega_dias');
            $table->boolean('incluye_igv')->default(false);
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            
            $table->decimal('total_costo_base', 10, 2)->default(0.00);
            
            // Guardamos de forma dinámica los porcentajes elegidos para esta cotización
            $table->decimal('porcentaje_margen_1', 5, 2)->default(33.00);
            $table->decimal('total_margen_1', 10, 2)->default(0.00);

            $table->decimal('porcentaje_margen_2', 5, 2)->default(38.00);
            $table->decimal('total_margen_2', 10, 2)->default(0.00);

            $table->decimal('porcentaje_margen_3', 5, 2)->default(43.00);
            $table->decimal('total_margen_3', 10, 2)->default(0.00);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizacions');
    }
};
