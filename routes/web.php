<?php
use App\Http\Controllers\AboutController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
// 
Route::get('/', IndexController::class);

Route::get('/contact', ContactController::class);

Route::get('/about_us', AboutController::class);

Route::get('/jobs', [JobController::class, "index"]);

Route::resource("blogs", PostController::class);

Route::resource("comments", CommentController::class);

Route::resource("tags", TagController::class);