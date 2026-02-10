<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // 1. Index Method
    public function index()
    {
        /**
         * contains all the comments from database
         */
        $comments = Comment::all();
        return view("comments.index", ["comments" => $comments]);
    }

    // 2. Create Method 
    public function create()
    {
        // Ideally, this logic belongs in a 'store' method
        // comment::create([   
        //     "auther" => "abdulrhaman", // Note: Check spelling of 'author' in your database!
        //     "content" => "trying my first post",
        //     "post_id" => 1,
        // ]);
        
        Comment::factory(50)->create();

        return redirect("/comment");
    }

    // 3. Show Method
    public function show($id)
    {
        $comment = comment::find($id);
        return view("comments.show", ["comment" => $comment]);
    }


    // 4. delete 
    public function destroy(){
        if(Comment::destroy(2)){
            return "screenSaysthatitdeleted";
        }
        return "no";
    }
}