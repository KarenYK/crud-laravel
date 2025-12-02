<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\projetos;

class ProjetosController extends Controller
{
    public function create(){
        return view('Projetos.create');
    }

    public function store (Request $request){

        Projetos::create([
            'id_projetos' => $request -> id_projetos,
            'nome' => $request -> nome,
            'descricao' => $request -> descricao,
            'data_inicio' => $request -> data_inicio,
            'data_fim' => $request -> data_fim,
            'id_usuario' => $request -> id_usuario,
            
        ]);
        return "Projeto Cadastrado com Sucesso";
        }
}

