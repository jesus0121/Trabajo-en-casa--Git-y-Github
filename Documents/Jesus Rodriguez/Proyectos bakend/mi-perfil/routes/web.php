<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/perfil', function () {
    return view('perfil');
});

Route::get('/perfil/interes', function () {
    return view('interes');
});

Route::get('/perfil/habilidades', function () {
    return view('habilidades');
});

Route::get('/perfil/metas', function () {
    return view('metas');
});
