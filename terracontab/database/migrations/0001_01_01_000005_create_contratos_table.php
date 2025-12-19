<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contratos', function (Blueprint $table) {
            $table->id('id_contrato');
            $table->enum('tipo_pago', ['Contado', 'Credito']);
            $table->decimal('precio_final', 12, 2);
            $table->decimal('enganche', 12, 2)->default(0);
            $table->integer('n_cuotas')->default(0);
            $table->decimal('tasa_interes', 5, 2)->default(0);
            $table->string('estado_contrato', 30)->default('Activo');
            $table->unsignedBigInteger('id_cliente');
            $table->unsignedBigInteger('id_lote');
            $table->date('fecha_contrato');
            $table->foreign('id_cliente')->references('id_cliente')->on('clientes')->onDelete('restrict');
            $table->foreign('id_lote')->references('id_terreno')->on('terrenos')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contratos');
    }
};
