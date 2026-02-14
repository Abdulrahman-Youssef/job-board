<?php 

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

//blogs
Route::post("/blog" , [PostController::class , "create"]);
Route::delete("/blog/{id}" , [PostController::class , "destroy"]);

//comment
Route::post('/comment' , [CommentController::class , "create"]);

//tags
Route::post("/tags" , [TagController::class , "create"]);
