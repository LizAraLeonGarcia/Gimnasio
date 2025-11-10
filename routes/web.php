<?php

use Illuminate\Support\Facades\Route;
// ************************************************************ Ruta default Inicio ************************************************************
Route::get('/', function () {
    return view('inicio');
})->name('inicio');
// **************************************************************** Ruta  Ayuda ****************************************************************
Route::get('/ayuda', function () {
    return view('ayuda');
})->name('ayuda');
// ************************************************************** Ruta  Conocenos **************************************************************
Route::get('/conocenos', function () {
    return view('conocenos');
})->name('conocenos');