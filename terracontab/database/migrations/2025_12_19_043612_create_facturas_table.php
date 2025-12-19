<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->bigIncrements('id_factura');
            $table->unsignedBigInteger('id_contrato');
            $table->unsignedBigInteger('id_pago')->nullable();
            $table->string('numero', 30)->unique();
            $table->date('fecha_emision');
            $table->string('cliente', 120);
            $table->string('cedula', 25)->nullable();
            $table->string('terreno', 50)->nullable();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('iva', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->string('estado', 20)->default('Emitida');

            $table->foreign('id_contrato')->references('id_contrato')->on('contratos')->onDelete('cascade');
            $table->foreign('id_pago')->references('id_pago')->on('pagos')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};
