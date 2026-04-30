<?php

use App\Http\Controllers\ContatoController;
use Illuminate\Support\Facades\Route;

// onde funciona
Route::get('/', function () {
    return redirect()->route('contatos.index');
});

// o que funciona
Route::resource('contatos', ContatoController::class);