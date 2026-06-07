<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // use HasFactory;
    // protected $table='categories';
    protected $fillable=['name', 'description', 'status']; //specifies which attributes can be mass assigned when creating or updating a category record in the database. By defining the $fillable property, you can protect against mass assignment vulnerabilities and ensure that only the specified attributes can be set through user input.
}
