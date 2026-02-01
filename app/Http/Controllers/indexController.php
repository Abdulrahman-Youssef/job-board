<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class indexController extends Controller
{
    function index (){
        return view("index");
    }

    function contact()
    {
        return view("contact");
    }
    
    function about_us()
    {
        return view("about_us");
    }
}
