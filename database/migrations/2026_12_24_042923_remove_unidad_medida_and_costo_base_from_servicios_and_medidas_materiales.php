<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servicios', function (Blueprint $table) {
            $table->dropColumn(['unidad_medida', 'costo_base']);
        });

        Schema::table('medidas_materiales', function (Blueprint $table) {
            $table->dropColumn(['unidad_medida', 'costo_base']);
        });
    }

    public function down(): void
    {
        Schema::table('servicios', function (Blueprint $table) {
            $table->string('unidad_medida', 255)->after('nombre');
            $table->decimal('costo_base', 10, 2)->after('unidad_medida');
        });

        Schema::table('medidas_materiales', function (Blueprint $table) {
            $table->string('unidad_medida', 255)->after('alto_cm');
            $table->decimal('costo_base', 10, 2)->after('unidad_medida');
        });
    }
};