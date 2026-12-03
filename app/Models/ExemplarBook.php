<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExemplarBook extends Model
{
    protected $table = 'exemplar_books';

    protected $fillable = [
        'book_id',
        'rak_id',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function rak()
    {
        return $this->belongsTo(RakBook::class, 'rak_id');
    }
}
