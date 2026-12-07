<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExemplarBook extends Model
{
    use SoftDeletes;

    protected $table = 'exemplar_books';

    protected $fillable = [
        'book_id',
        'rak_id',
        'kode_salinan',
        'status',
        'kondisi_buku',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function rak()
    {
        return $this->belongsTo(RakBook::class, 'rak_id');
    }

    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia');
    }
}