<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::all();

        return view("tags.index", ["tags" => $tags]);
    }


    public function create()
    {
        Tag::create([
            "title" => 'Laravel',
        ]);

        return redirect("/tags/index");
    }

    public function testMany()
    {
        $tag = Tag::find(1);

        $tag->posts()->attach(1);

        return redirect("/tags/index");
    }

}
