<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    //i dont have to make this line cuz already the name of the tables is plural  
    
    protected $table = "comments";
    protected $filliable =["auther" , "content" , "Post_id"];
    
    protected $guarded = ["id"];
    function post(){
        return $this->belongsTo(Post::class);
    }
}
