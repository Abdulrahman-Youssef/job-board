<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
     // important for the uuid 
    use HasFactory, HasUuids;

    // we know its important becasue we have test adding the bolgs without it and it worked 
    protected $primaryKey = "id";
    // not important for uuid 
    protected $keyType = 'string';
    //not important for uuid 
    public $incrementing = false;
    protected $table = "tags";

    protected $fillable = ["title"];

    protected $guarded =["id"];

    public function posts(){
        return $this->belongsToMany(Post::class);
    }

}
