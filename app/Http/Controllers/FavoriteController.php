<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /** Toggle favorit */
    public function toggle(Request $request, Book $book)
    {
        $user = Auth::user();

        if ($user->favorites()->where('book_id', $book->id)->exists()) {
            $user->favorites()->detach($book->id);
            $msg = 'Buku "' . $book->judul . '" dihapus dari favorit.';
        } else {
            $user->favorites()->attach($book->id);
            $msg = 'Buku "' . $book->judul . '" ditambahkan ke favorit!';
        }

        return back()->with('success', $msg);
    }

    /** Halaman daftar favorit */
    public function index()
    {
        $favorites = Auth::user()->favorites()->get();
        return view('dashboard.favorites', compact('favorites'));
    }
}
