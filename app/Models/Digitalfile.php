<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Digitalfile extends Model
{
    protected $table = 'digitalfiles';

    protected $fillable = [
        'book_id',
        'file_type',
        'file_size',
        'file_path',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}