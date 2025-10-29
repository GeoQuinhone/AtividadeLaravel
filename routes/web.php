<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TarefaController;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//http://127.0.0.1:8000/teste/50
Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');

Route::get('/products', [ProductController::class, 'index']);

//http://127.0.0.1:8000/clients/create
Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');

//http://127.0.0.1:8000/clients/1 (recebe um id)
Route::get('/clients/{id}', [ClientController::class, 'show'])->name('clients.show');

//http://127.0.0.1:8000/clients/1/edit
Route::get('/clients/{id}/edit', [ClientController::class, 'edit'])->name('clients.edit');

Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');

//Atividade
Route::resource('/categorias', CategoriaController::class );

Route::resource('/tarefas', TarefaController::class);
