<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookAuthor extends Pivot
{
    use SoftDeletes;

    protected $table = 'book_authors'; // ✅ sesuai ERD

    public $incrementing = true; // ✅ karena ada kolom id di ERD

    protected $dates = ['deleted_at'];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}