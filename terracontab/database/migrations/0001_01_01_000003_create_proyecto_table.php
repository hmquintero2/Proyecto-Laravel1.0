<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('proyectos', function (Blueprint $table) {
        $table->id('id_proyecto');
        $table->string('nombre');
        $table->string('codigo')->unique();
        $table->string('ubicacion')->nullable();
        $table->enum('estado', ['Activo', 'Inactivo'])->default('Activo');
        $table->timestamp('fecha_creacion')->useCurrent();
        $table->timestamps();
    });
}
};