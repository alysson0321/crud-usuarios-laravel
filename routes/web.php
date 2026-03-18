<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;

// Rota base
Route::get('/', [UserController::class, 'index'])->name('user.index');

// Rota para mostrar o formulário de criação de usuário
Route::get('/create-user', [UserController::class, 'create'])->name('users.create');

// Rota para salvar o usuário no banco
Route::post('/store.user', [UserController::class, 'store'])->name('users.store');

// Rota para visualizar os detalhes do usuário
Route::get('show-user/{user}', [UserController::class, 'show'])->name('users.show');

// Rota para carregar o formulário de edição
Route::get('/edit-user/{user}', [UserController::class, 'edit'])->name('users.edit');

// Rota para atualizar os dados do usuário
Route::put('/update-user/{user}', [UserController::class, 'update'])->name('users.update');

// Rota para deletar um usuário
Route::delete('/destroy-user/{user}', [UserController::class, 'destroy'])->name('users.destroy');
