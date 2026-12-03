<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publisher extends Model
{
    protected $table = 'publishers';
    protected $fillable = [
        'nama_penerbit',
        'email',
        'telepon',
        'alamat',
    ];
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
