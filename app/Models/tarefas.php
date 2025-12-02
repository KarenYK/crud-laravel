<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tarefas extends Model
{
    public $timestamps = false;
    protected $fillable = ['cod_tarefa', 'titulo', 'descricao', 'status', 'usuario_cod', 'projeto_cod'];
}
