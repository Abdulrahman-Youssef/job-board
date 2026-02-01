<?php

use App\Http\Controllers\indexController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\jobController;

Route::get('/', [indexController::class , 'index']);
Route::get('/contact', [indexController::class , 'contact']);
Route::get('/about_us', [indexController::class , 'about_us']);


Route::get('/job',[jobController::class , "index"]);


