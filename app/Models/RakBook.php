<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RakBook extends Model
{
    protected $table = 'rak_books';

    protected $fillable = [
        'kode_rak',
        'nama_rak',
        'lokasi_rak',
        'keterangan',
    ];

    public function exemplarBooks()
    {
        return $this->hasMany(ExemplarBook::class, 'rak_id');
    }
}
