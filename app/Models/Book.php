<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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

    // Panggil di Blade cukup dengan: $book->cover_url
    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover) {
            return null;
        }

        return Str::startsWith($this->cover, ['http://', 'https://'])
            ? $this->cover
            : asset('storage/'.$this->cover);
    }

    public function bookCategories()
    {
        return $this->hasMany(BookCategory::class);
    }


    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'book_categories', 'book_id', 'category_id');
    }

    public function authors()
    {
        return $this->belongsToMany(Author::class, 'book_authors')
            ->using(BookAuthor::class)  // ✅ pakai custom pivot
            ->withPivot('id')           // ✅ sertakan id pivot
            ->withTimestamps();
    }

    public function exemplars()
    {
        return $this->hasMany(ExemplarBook::class);
    }
}
