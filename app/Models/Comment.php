<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
     // important for the uuid 
    use HasFactory, HasUuids;

    // we know its important becasue we have test adding the bolgs without it and it worked 
    protected $primaryKey = "id";
    // not important for uuid 
    protected $keyType = 'string';
    //not important for uuid 
    public $incrementing = false;
    //i dont have to make this line cuz already the name of the tables is plural     
    protected $table = "comments";
    protected $filliable =["author" , "content" , "Post_id"];
    
    protected $guarded = ["id"];
    function post(){
        return $this->belongsTo(Post::class);
    }
}
