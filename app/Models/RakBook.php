<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RakBook extends Model
{
    protected $table = 'rak_books';
    protected $fillable = [
        'nama_rak',
    ];

    public function exemplarBooks()
    {
        return $this->hasMany(ExemplarBook::class, 'rak_id');
    }
}
