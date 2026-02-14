<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
// 
Route::get('/', [IndexController::class , 'index']);
Route::get('/contact', [IndexController::class , 'contact']);
Route::get('/about_us', [IndexController::class , 'about_us']);
Route::get('/job',[JobController::class , "index"]);

//blog
Route::resource("blogs" , PostController::class);
Route::resource("comments" , CommentController::class);
Route::resource("tags" , TagController::class);