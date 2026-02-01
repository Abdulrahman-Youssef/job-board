<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class jobController extends Controller
{


    function index()
    {
        // this is the clearest way to understand the MVC here we are in
        // the controlelr C calling calling the model M to show/display it in the view MVC 
        $jobs = Job::all();
        return view("job.index", ["jobs" => $jobs]);
    }

    

}
