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
//blog
Route::get("/blog" , [PostController::class , "index"]);
Route::get("/createBlog" , [PostController::class , "create"]);
Route::get("/deleteBlog" , [PostController::class , "destroy"]);
Route::get("/blog/{id}" , [PostController::class , "show"]);
// job
Route::get('/job',[JobController::class , "index"]);
//comment
Route::get('/comment' , [CommentController::class , "index"]);
Route::get('/CreateCommnet' , [CommentController::class , "create"]);
Route::get('/commnet/{id}' , [CommentController::class , "show"]);

//tags 
Route::get('/tags/index' , [TagController::class , "index"]);
Route::get("/tags/create" , [TagController::class , "create"]);
Route::get("/tags/many" , [TagController::class , "testMany"]);



