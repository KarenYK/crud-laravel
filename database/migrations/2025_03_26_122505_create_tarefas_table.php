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
        Schema::create('tarefas', function (Blueprint $table) {
        $table->increments('cod_tarefas');
        $table->string('titulo');
        $table->text('descricao')->nullable();
        $table->enum('status', ['pendente', 'em andamento', 'concluida'])->default('pendente');
        $table->integer('usuario_cod')->unsigned();
        $table->foreign('usuario_cod')->references('cod_usuarios')->on('usuarios');
        $table->integer('projeto_cod')->unsigned();
        $table->foreign('projeto_cod')->references('id_projetos')->on('projetos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarefas');
    }
};
