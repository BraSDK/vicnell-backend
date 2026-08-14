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
        Schema::create('maquinas', function (Blueprint $table) {
            $table->id();
            // Relación con el proveedor dueño de la máquina
            $table->foreignId('proveedor_id')->constrained('proveedores')->onDelete('cascade');
            
            $table->string('nombre'); // Ej: "Heidelberg Speedmaster 52"
            
            // Límites físicos para la calculadora de cortes (en centímetros)
            $table->decimal('formato_max_ancho', 8, 2);
            $table->decimal('formato_max_alto', 8, 2);
            
            // Costos operativos
            $table->decimal('costo_por_millar', 10, 2)->default(0.00);
            
            // Lógica de Imprenta (Placas)
            $table->boolean('requiere_placas')->default(false);
            $table->decimal('costo_por_placa', 10, 2)->default(0.00);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maquinas');
    }
};
