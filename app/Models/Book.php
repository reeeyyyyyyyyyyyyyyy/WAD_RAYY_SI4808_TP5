<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    use HasFactory;
   
    protected $table = 'books';

    protected $fillable = [
        'title',
        'author',
        'published_year',
        'is_available',
    ];
}