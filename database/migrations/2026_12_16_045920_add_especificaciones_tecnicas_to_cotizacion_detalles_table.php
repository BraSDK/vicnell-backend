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
        Schema::table('cotizacion_detalles', function (Blueprint $table) {
            if (!Schema::hasColumn('cotizacion_detalles', 'formato')) {
                $table->string('formato', 150)->nullable()->after('descripcion_elemento');
            }
            if (!Schema::hasColumn('cotizacion_detalles', 'material')) {
                $table->string('material', 150)->nullable()->after('formato');
            }
            if (!Schema::hasColumn('cotizacion_detalles', 'impresion')) {
                $table->string('impresion', 150)->nullable()->after('material');
            }
            if (!Schema::hasColumn('cotizacion_detalles', 'acabados')) {
                $table->text('acabados')->nullable()->after('impresion');
            }
            if (!Schema::hasColumn('cotizacion_detalles', 'unidad_medida')) {
                $table->string('unidad_medida', 30)->nullable()->default('unid.')->after('cantidad');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cotizacion_detalles', function (Blueprint $table) {
            $table->dropColumn(['formato', 'material', 'impresion', 'acabados', 'unidad_medida']);
        });
    }
};
