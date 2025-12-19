<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id('id_reserva');

            $table->date('fecha_reserva');
            $table->decimal('monto_reserva', 10, 2);

            // Fecha de caducidad (se calcula en el controlador)
            $table->date('fecha_caducidad');

            $table->enum('estado', ['Reservado', 'Disponible'])->default('Reservado');

            // Relaciones
            $table->unsignedBigInteger('id_cliente');
            $table->unsignedBigInteger('id_terreno');

            // Foreign keys
            $table->foreign('id_cliente')
                  ->references('id_cliente')
                  ->on('clientes')
                  ->onDelete('cascade');

            $table->foreign('id_terreno')
                  ->references('id_terreno')
                  ->on('terrenos')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
