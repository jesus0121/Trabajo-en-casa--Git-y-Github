<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/calculadora', function () {
    return view('calculadora');
});

Route::get('/lista', function () {
    return view('lista', ['tareas' => session('tareas', [])]);
})->name('lista');

Route::post('/lista/agregar', function (Request $request) {
    $tarea = trim($request->input('tarea'));
    if ($tarea !== '') {
        $tareas = session('tareas', []);
        $tareas[] = $tarea;
        session(['tareas' => $tareas]);
    }
    return redirect()->route('lista');
})->name('lista.agregar');

Route::post('/lista/eliminar', function (Request $request) {
    $indice = $request->input('indice');
    $tareas = session('tareas', []);
    if (isset($tareas[$indice])) {
        unset($tareas[$indice]);
        $tareas = array_values($tareas);
        session(['tareas' => $tareas]);
    }
    return redirect()->route('lista');
})->name('lista.eliminar');