<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\jobController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/new', function () {
    return "new page";
});

Route::get('/job',[jobController::class , "index"]);


