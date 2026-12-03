<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot; // atau Model

class BookCategory extends Pivot
{
    protected $table = 'book_category';

    public $incrementing = true; // karena migration pakai $table->id()

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
