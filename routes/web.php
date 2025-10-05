<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutoController;

Route::get('/', function () {
    return view('welcome');
});

route::get("/produtos",[ProdutoController::class, 'index'])->name('produtos.index');
route::get("/produtos/create",[ProdutoController::class, 'create'])->name('produtos.create');
route::post("/produtos",[ProdutoController::class, 'store'])->name('produtos.store');
route::get("/produtos/{id}/edit",[ProdutoController::class, 'edit'])->name('produtos.edit');
route::put("/produtos/{id}",[ProdutoController::class, 'update'])->name('produtos.update');
route::delete("/produtos/{id}",[ProdutoController::class, 'destroy'])->name('produtos.destroy');

