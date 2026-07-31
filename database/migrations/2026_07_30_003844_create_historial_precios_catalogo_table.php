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
        Schema::create('historial_precios_catalogo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_catalogo_id')->constrained('item_catalogos')->onDelete('cascade');
            $table->decimal('costo_anterior', 10, 2);
            $table->decimal('costo_nuevo', 10, 2);
            $table->foreignId('usuario_id')->nullable()->constrained('users')->onDelete('set null'); // Quién cambió el precio
            $table->timestamps(); // 'created_at' funcionará perfectamente como 'fecha_cambio'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_precios_catalogo');
    }
};
