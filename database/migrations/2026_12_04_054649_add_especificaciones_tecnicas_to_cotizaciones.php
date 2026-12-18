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
        Schema::table('cotizaciones', function (Blueprint $table) {
            $table->string('forma_pago', 100)->nullable()->after('tiempo_entrega_dias');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            $table->string('formato', 150)->nullable()->after('descripcion_elemento');
            $table->string('material', 150)->nullable()->after('formato');
            $table->string('impresion', 150)->nullable()->after('material');
            $table->text('acabados')->nullable()->after('impresion');
            $table->string('unidad_medida', 30)->default('unid.')->after('cantidad');
        });
    }
};
