<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'dikembalikan_pada',
        'status',
    ];

    protected $casts = [
        'tanggal_pinjam'    => 'date',
        'tanggal_kembali'   => 'date',
        'dikembalikan_pada' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function isLate(): bool
    {
        return $this->status === 'dipinjam'
            && $this->tanggal_kembali !== null
            && now()->isAfter($this->tanggal_kembali);
    }
}
