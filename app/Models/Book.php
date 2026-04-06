<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'judul', 'penulis', 'genre', 'color', 'stok',
        'deskripsi', 'penerbit', 'tahun_terbit', 'jumlah_halaman', 'image'
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }
}
