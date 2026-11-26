<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
});

Route::get('/problema', function () {
    return view('problema');
});

Route::get('/solucion', function () {
    return view('solucion');
});

Route::get('/juegos', function () {
    return view('juegos');
});

Route::get('/cbta35', function () {
    return view('cbta35');
});

Route::get('/acerca-de', function () {
    return view('acerca_de');
});

Route::get('/sopa-de-letras', function () {
    return view('s_d_l');
});

Route::get('/referencias', function () {
    return view('referencias');
});