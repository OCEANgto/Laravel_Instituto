<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main');
});

Route::view('/about', 'about');
/*
Route::view("/", "main");
Route:get("alumno",fn()=>"<h1>Hola mundo</h1>");
*/
