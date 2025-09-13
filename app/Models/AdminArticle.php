<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminArticle extends Model
{
    protected $table = 'articles';

    protected $fillable = ['title', 'about', 'body', 'add', 'author', 'image'];
}
