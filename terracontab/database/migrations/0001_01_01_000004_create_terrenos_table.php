<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
 public function up(): void
{
    Schema::create('terrenos', function (Blueprint $table) {
        $table->id('id_terreno');
        $table->unsignedBigInteger('proyecto_id');
        $table->string('numero_terreno');
        $table->decimal('area_m2', 10, 2);
        $table->decimal('precio_base', 12, 2)->nullable();
        $table->enum('estado', ['Disponible', 'Reservado', 'Vendido', 'Bloqueado'])->default('Disponible');
        $table->string('plano_path')->nullable(); // ruta de la imagen del plano
        $table->timestamps();

        $table->foreign('proyecto_id')
              ->references('id_proyecto')
              ->on('proyectos')
              ->onDelete('cascade');
    });
}
};

