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
        Schema::create('movimiento_inventarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_catalogo_id')->constrained('item_catalogos')->onDelete('cascade');
            $table->foreignId('usuario_id')->nullable()->constrained('users')->onDelete('set null'); // Quién lo registró
            
            $table->enum('tipo_movimiento', ['ingreso', 'salida']);
            $table->integer('cantidad');
            $table->string('motivo'); // Ej: "Ingreso por Orden de Trabajo OT-2026-0001", "Ajuste de inventario manual"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimiento_inventarios');
    }
};
