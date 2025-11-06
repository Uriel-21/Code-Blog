<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
}) -> name ('blog.index');

Route::get('/tutoriales', function () {
    return view ('tutoriales');
}) -> name ('blog.tutoriales');

Route::get('/contacto', function () {
    return view ('contacto');
}) -> name ('blog.contacto');

Route::get('/articulos', function () {
    return view ('articulos');
}) -> name ('blog.articulos');
