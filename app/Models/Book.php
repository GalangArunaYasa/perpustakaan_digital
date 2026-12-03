<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

    protected $fillable = [
        'category_id',
        'publisher_id',
        'judul',
        'isbn',
        'tahun_terbit',
        'deskripsi',
        'jumlah_halaman',
        'cover',
        'bahasa',
        'edisi',
        'total_stock',
        'stock_tersedia',
    ];

    public function bookCategories()
    {
        return $this->hasMany(BookCategory::class);
    }
    public function bookAuthors()
    {
        return $this->hasMany(BookAuthor::class);
    }

    public function publisher(){
        return $this->belongsTo(Publisher::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'book_categories', 'book_id', 'category_id');
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class, 'book_authors', 'book_id', 'author_id');
    }
    
}
