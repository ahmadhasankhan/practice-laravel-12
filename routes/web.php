<?php

use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('home');
});

//Route::get('test', [\App\Http\Controllers\GenerateImageController::class, 'test']);
//Route::get('image', \App\Http\Controllers\GenerateImageController::class);