<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'member_id',
        'kode_pengembalian',
        'tanggal_kembali',
        'status',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function detailPengembalians()
    {
        return $this->hasMany(DetailPengembalian::class, 'pengembalian_id');
    }
}
