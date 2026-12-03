<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $table = 'authors';

    protected $fillable = [
        'nama_penulis',
    ];

    public function bookAuthors()
    {
        return $this->hasMany(BookAuthor::class);
    }
}
