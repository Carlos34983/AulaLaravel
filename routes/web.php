<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExemploController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/exemplo', [ExemploController::class, 'index']);
Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contato-salvar', [ContactController::class, 'storeDataEncrypt'])->name('contato.salvar');
Route::get('/products', [ProductController::class, 'index']);
