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
        Schema::table('orden_trabajo_detalles', function (Blueprint $table) {
            $table->string('estado_entrega', 30)->default('pendiente')->after('subtotal');
            $table->timestamp('fecha_entrega')->nullable()->after('estado_entrega');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orden_trabajo_detalles', function (Blueprint $table) {
            //
        });
    }
};
