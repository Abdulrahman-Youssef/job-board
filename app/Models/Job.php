<?php

namespace App\Models;


class Job 
{
    public static function all()
    {
        // get all the jobs 
        return [
            ["title" => "software engineer", "salary" => "$1000"],
            ["title" => "staff engineer" , "salary" => "$50000"],
        ];
    }
}
