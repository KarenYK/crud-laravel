<?php

use App\http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/usuarios/novo', function (){
    return view ('usuarios');
});

Route::get('/projetos/novo', function (){
    return view ('projetos');
});

Route::get('/tarefas/novo', function (){
    return view ('tarefas');
});

Route::get('/comentarios/novo', function (){
    return view ('comentarios');
});

Route::post('usuarios/novo/store', 'App\Http\Controllers\UsuariosController@store')->name('cadastrar_usuario');
Route::get('usuarios/ver/{cod_usuarios}','App\Http\Controllers\UsuariosController@show_usuario')->name('show_usuarios');
Route::get('usuarios/excluir/{cod_usuarios}', 'App\Http\Controllers\UsuariosController@delete')->name('excluir_usuarios');
Route::post('excluir/excluir2', 'App\Http\Controllers\UsuariosController@destroy')->name('destroy_usuario');

Route::post('projetos/novo/store', 'App\Http\Controllers\ProjetosController@store')->name('cadastrar_projeto');
Route::post('tarefas/novo/store', 'App\Http\Controllers\TarefasController@store')->name('cadastrar_tarefa');

