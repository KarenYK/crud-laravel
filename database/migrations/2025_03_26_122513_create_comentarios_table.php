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
        Schema::create('comentarios', function (Blueprint $table) {
            $table->increments('id_comentarios');
            $table->text('conteudo');
            $table->timestamp('data_comentario')->useCurrent();
            $table->integer('usuarios_id')->unsigned();
            $table->foreign('usuarios_id')->references('cod_usuarios')->on('usuarios');
            $table->integer('tarefas_cod')->unsigned();
            $table->foreign('tarefas_cod')->references('cod_tarefas')->on('tarefas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comentarios');
    }
};
