<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $table = 'authors';

    protected $fillable = [
        'nama_penulis',
        'email',
    ];

    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_authors')
            ->using(BookAuthor::class)  // ✅ pakai custom pivot
            ->withPivot('id')           // ✅ sertakan id pivot
            ->withTimestamps();
    }
}
