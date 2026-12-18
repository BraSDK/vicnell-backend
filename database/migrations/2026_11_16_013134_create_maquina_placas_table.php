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

        // 1. Eliminamos la columna antigua de la tabla padre
        Schema::table('maquinas', function (Blueprint $table) {
            if (Schema::hasColumn('maquinas', 'costo_por_placa')) {
                $table->dropColumn('costo_por_placa');
            }
        });

        Schema::create('maquina_placas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maquina_id')->constrained('maquinas')->onDelete('cascade');
            $table->string('tipo'); // Ej: 'CMYK (Color)', 'Blanco y Negro', 'Pantone'
            $table->decimal('costo', 10, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maquina_placas');

        Schema::table('maquinas', function (Blueprint $table) {
            $table->decimal('costo_por_placa', 10, 2)->default(0.00)->after('requiere_placas');
        });
    }
};
