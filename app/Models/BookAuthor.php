<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class BookAuthor extends Pivot
{
    protected $table = 'book_author';

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
    
    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}
