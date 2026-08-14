<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cotizacion_detalles', function (Blueprint $table) {
            // Agregamos el campo para guardar el plano generado en tiempo real
            $table->string('pdf_corte_personalizado')->nullable()->after('subtotal_proveedor');
        });

        // Actualizamos el ENUM para que acepte 'maquina' como un nuevo tipo de servicio polimórfico
        DB::statement("ALTER TABLE cotizacion_detalles MODIFY COLUMN tipo_item ENUM('medida_material', 'servicio', 'maquina') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cotizacion_detalles', function (Blueprint $table) {
            $table->dropColumn('pdf_corte_personalizado');
        });

        // Revertimos el ENUM a su estado original
        DB::statement("ALTER TABLE cotizacion_detalles MODIFY COLUMN tipo_item ENUM('medida_material', 'servicio') NOT NULL");
    }
};
