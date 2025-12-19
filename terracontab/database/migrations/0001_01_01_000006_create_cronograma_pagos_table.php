<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cronograma_pagos', function (Blueprint $table) {
            $table->id('id_cronograma');
            $table->integer('n_cuota');
            $table->decimal('capital', 12, 2);
            $table->decimal('interes', 12, 2);
            $table->decimal('monto_total', 12, 2);
            $table->date('fecha_vencimiento');
            $table->decimal('saldo_restante', 12, 2);
            $table->string('estado_cuota', 20)->default('Pendiente');
            $table->unsignedBigInteger('id_contrato');
            $table->foreign('id_contrato')->references('id_contrato')->on('contratos')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cronograma_pagos');
    }
};
