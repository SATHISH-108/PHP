<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posts extends Model
{
    // protected $fillable=['title','name','email','password','body','image','status']; //specifies which attributes can be mass assigned when creating or updating a post record in the database. By defining the $fillable property, you can protect against mass assignment vulnerabilities and ensure that only the specified attributes can be set through user input.
    protected $fillable=['title','body'];
    
}
