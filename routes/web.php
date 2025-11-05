<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AlunoController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/dashboard', 'dashboard');

Route::prefix('aluno')->group(function(){
    Route::get('/listar', [AlunoController::class, 'listar']);
    // Route::view('/listar', 'listar_alunos');
});