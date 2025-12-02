<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class comentarios extends Model
{
    public $timestamps = false;
    protected $fillable = ['id_comentario', 'conteudo', 'data_comentario', 'usuarios_id', 'tarefas_cod'];
}
