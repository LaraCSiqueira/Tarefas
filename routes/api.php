<?php

use App\Http\Controllers\TarefaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//pegar e trazer informações
Route::get('/tarefa', [TarefaController::class, 'index']);

//find/{id} -> pesquisa alguma coisa que exista na tabela no campo id.
//{id}-> a nossa rota vai estar esperando, no nosso caso, o id
Route::get('/tarefa/find/{id}', [TarefaController::class, 'show']);

//inserir algo
Route::post('/tarefa', [TarefaController::class, 'store']);

//alterar oq já existe
Route::put('/tarefa', [TarefaController::class, 'uptade']);

//excluir
Route::delete('/tarefa/delete/{i}', [TarefaController::class, 'delete']);

