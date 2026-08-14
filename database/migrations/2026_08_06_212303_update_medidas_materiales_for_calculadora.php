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
        Schema::table('medidas_materiales', function (Blueprint $table) {
            // 1. Eliminamos el texto libre antiguo
            $table->dropColumn('dimensiones');
            
            // 2. Agregamos las medidas exactas para matemáticas (en centímetros)
            $table->decimal('ancho_cm', 8, 2)->after('proveedor_id');
            $table->decimal('alto_cm', 8, 2)->after('ancho_cm');
            
            // 3. Máquina sugerida y el plano base (si aplica)
            $table->foreignId('maquina_id')->nullable()->constrained('maquinas')->onDelete('set null')->after('alto_cm');
            $table->string('pdf_corte_base')->nullable()->after('costo_base');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medidas_materiales', function (Blueprint $table) {
            $table->string('dimensiones')->after('proveedor_id');
            $table->dropForeign(['maquina_id']);
            $table->dropColumn(['ancho_cm', 'alto_cm', 'maquina_id', 'pdf_corte_base']);
        });
    }
};
