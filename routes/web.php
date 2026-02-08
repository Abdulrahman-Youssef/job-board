<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\indexController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\jobController;

Route::get('/', [indexController::class , 'index']);
Route::get('/contact', [indexController::class , 'contact']);
Route::get('/about_us', [indexController::class , 'about_us']);
Route::get("/blog" , [PostController::class , "index"]);
Route::get("/createBlog" , [PostController::class , "create"]);
Route::get("/deleteBlog" , [PostController::class , "destroy"]);
Route::get("/blog/{id}" , [PostController::class , "show"]);
Route::get('/job',[jobController::class , "index"]);
Route::get('/comment' , [CommentController::class , "index"]);
Route::get('/CreateCommnet' , [CommentController::class , "create"]);
Route::get('/commnet/{id}' , [CommentController::class , "show"]);




