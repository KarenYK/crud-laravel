<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\usuarios;

class UsuariosController extends Controller
{
    public function create(){
        return view('Usuarios.create');
    }

    public function store (Request $request){

        Usuarios::create([
            'cod_usuarios' => $request -> cod_usuarios,
            'nome' => $request -> nome,
            'email' => $request -> email,
            
        ]);
        return "Usuário Cadastrado com Sucesso";
        }

    public function show_usuario ($cod_usuarios){

        $usuario = usuarios::where('cod_usuarios',$cod_usuarios)->first();
        return view ('show_usuario', ['usuario' => $usuario]);
    }

    public function delete($cod_usuarios){
        $usuario = usuarios::where('cod_usuarios',$cod_usuarios)->first();
        return view('excluir_usuarios',['usuario'=>$usuario]);
    }

    public function destroy(Request $request){

        usuarios::where('cod_usuarios', $request->cod_usuarios)->delete();
        return"Usuário excluído com sucesso";
    }
}
