<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutoController;

Route::get('/', function () {
    return view('welcome');
});

route::get("/produtos",[ProdutoController::class, 'index'])->name('produtos.index');
route::get("/produtos/create",[ProdutoController::class, 'create'])->name('produtos.create');
route::post("/produtos",[ProdutoController::class, 'store'])->name('produtos.store');
