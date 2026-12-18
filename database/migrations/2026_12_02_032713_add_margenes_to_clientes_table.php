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
        Schema::table('clientes', function (Blueprint $table) {
            $table->decimal('margen_1', 5, 2)->nullable()->after('direccion');
            $table->decimal('margen_2', 5, 2)->nullable()->after('margen_1');
            $table->decimal('margen_3', 5, 2)->nullable()->after('margen_2');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn(['margen_1', 'margen_2', 'margen_3']);
        });
    }
};
