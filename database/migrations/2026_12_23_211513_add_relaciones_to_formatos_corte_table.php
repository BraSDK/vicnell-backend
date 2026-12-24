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
        Schema::table('formatos_corte', function (Blueprint $table) {
            $table->foreignId('proveedor_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('proveedores')
                  ->nullOnDelete();

            $table->foreignId('material_id')
                  ->nullable()
                  ->after('proveedor_id')
                  ->constrained('materiales')
                  ->nullOnDelete();

            $table->foreignId('servicio_id')
                  ->nullable()
                  ->after('material_id')
                  ->constrained('servicios')
                  ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('formatos_corte', function (Blueprint $table) {
            $table->dropForeign(['proveedor_id']);
            $table->dropForeign(['material_id']);
            $table->dropForeign(['servicio_id']);
            $table->dropColumn(['proveedor_id', 'material_id', 'servicio_id']);
        });
    }
};
