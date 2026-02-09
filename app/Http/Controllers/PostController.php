<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{

    
    // 1. Index Method
    public function index()
    {
        /**
         * contains all the posts from database
         */
        $posts = Post::all();
        return view("posts.index", ["posts" => $posts]);
    }

    // 2. Create Method 
    public function create()
    {
        // Ideally, this logic belongs in a 'store' method
        Post::create([
            "title" => "this is the first title",
            "body" => "trying my first post",
            "published" => 1,
            "author" => "abdulrhaman", // Note: Check spelling of 'author' in your database!
        ]);

        return redirect("/blog");
    }

    // 3. Show Method
    public function show($id)
    {
        $post = Post::find($id);
        return view("posts.show", ["post" => $post]);
    }

   public function destroy(){
        if(Post::destroy(1)){
            return "screenSaysthatitdeleted";
        }
        return "no";
    }

    public function testMany()
    {
        $post = post::find(1);

        $post->tags()->attach(1);

        return redirect("/tags/index");
    }
}