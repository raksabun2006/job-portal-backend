<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::any('/docs', function () {
    return view('l5-swagger::index');
});