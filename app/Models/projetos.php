<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class projetos extends Model
{
    public $timestamps = false;
    protected $fillable = ['id_projeto', 'nome', 'descricao', 'data_inicio', 'data_fim', 'id_usuario'];
}
