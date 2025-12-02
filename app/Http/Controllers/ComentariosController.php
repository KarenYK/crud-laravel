<?php

namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\Comentarios;

class ComentariosController extends Controller
{
    public function create(){
        return view('Comentarios.create');
    }


// public function store (Request $request){

//     Comentarios::create([
//         'id_comentarios' => $request -> id_comentarios,
//         'conteudo' => $request -> conteudo,
//         'data_comentario' => $request -> data_comentario,
//         'usuarios_id' => $request -> usuario_id,
//         'tarefas_cod' => $request -> tarefas_cod,
//     ]);
//     return "Comentário Realizado com Sucesso";
//     }
}