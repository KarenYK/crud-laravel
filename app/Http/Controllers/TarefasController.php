<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\tarefas;

class TarefasController extends Controller
{
    public function create(){
        return view('Tarefas.create');
    }

    public function store (Request $request){

        Tarefas::create([
            'cod_tarefas' => $request -> cod_tarefas,
            'titulo' => $request -> titulo,
            'descricao' => $request -> descricao,
            'enum' => $request -> status,
            'usuario_cod' => $request -> usuario_cod,
            'projeto_cod' => $request -> projeto_cod,
            
        ]);
        return "Tarefa Cadastrada com Sucesso";
        }
}
