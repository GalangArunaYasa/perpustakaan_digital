<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Denda extends Model
{
    use HasFactory;

    protected $table = 'dendas';

    protected $fillable = [
        'pengembalian_id',
        'jenis_denda',
        'jumlah_denda',
        'catatan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_denda' => 'decimal:2',
        ];
    }

    public function pengembalian(): BelongsTo
    {
        return $this->belongsTo(Pengembalian::class, 'pengembalian_id');
    }

    public function scopeBelumDibayar($query)
    {
        return $query->where('status', 'belum_dibayar');
    }

    public function scopeSudahDibayar($query)
    {
        return $query->where('status', 'sudah_dibayar');
    }
}