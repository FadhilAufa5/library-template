<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    /** Halaman katalog + form pinjam */
    public function index(Request $request)
    {
        $user = Auth::user();

        // ── Filter & Sort params ──────────────────────────────────
        $search  = $request->input('search', '');        // cari judul / penulis
        $genre   = $request->input('genre', '');         // filter kategori
        $sortBy  = in_array($request->input('sort'), ['judul', 'penulis', 'genre', 'stok'])
                    ? $request->input('sort') : 'judul';
        $sortDir = $request->input('dir', 'asc') === 'desc' ? 'desc' : 'asc';

        // ── Query buku ────────────────────────────────────────────
        $query = Book::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul',   'like', "%{$search}%")
                  ->orWhere('penulis', 'like', "%{$search}%");
            });
        }

        if ($genre !== '') {
            $query->where('genre', $genre);
        }

        $books = $query->orderBy($sortBy, $sortDir)->get();

        // Semua genre unik untuk dropdown filter
        $genres = Book::select('genre')->distinct()->orderBy('genre')->pluck('genre');

        $dipinjam = Borrowing::where('user_id', $user->id)
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->pluck('book_id')
            ->toArray();

        $favoritIds = $user->favorites()->pluck('book_id')->toArray();

        return view('dashboard.catalog', compact(
            'books', 'dipinjam', 'favoritIds',
            'genres', 'search', 'genre', 'sortBy', 'sortDir'
        ));
    }

    /** Proses peminjaman */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|integer|exists:books,id',
        ]);

        $user = Auth::user();
        $book = Book::findOrFail($request->book_id);

        // Cek stok
        if ($book->stok < 1) {
            return back()->with('error', 'Stok buku "' . $book->judul . '" habis.');
        }

        // Cek sudah dipinjam sebelumnya
        $sudahPinjam = Borrowing::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Kamu sudah meminjam buku ini dan belum dikembalikan.');
        }

        // Gunakan DB transaction agar stok dan peminjaman konsisten
        \DB::transaction(function () use ($user, $book) {
            Borrowing::create([
                'user_id'         => $user->id,
                'book_id'         => $book->id,
                'tanggal_pinjam'  => now()->toDateString(),
                'tanggal_kembali' => now()->addDays(7)->toDateString(),
                'status'          => 'dipinjam',
            ]);

            $book->decrement('stok');
        });

        return back()->with('success', 'Buku "' . $book->judul . '" berhasil dipinjam! Kembalikan dalam 7 hari.');
    }

    /** Kembalikan buku */
    public function return(Request $request, Borrowing $borrowing)
    {
        // Pastikan pinjaman milik user yang sedang login
        abort_if($borrowing->user_id !== Auth::id(), 403);

        // Cegah double-return: hanya proses jika masih dipinjam / terlambat
        if (!in_array($borrowing->status, ['dipinjam', 'terlambat'])) {
            return back()->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update([
                'status'            => 'dikembalikan',
                'dikembalikan_pada' => now()->toDateString(),
            ]);

            $borrowing->book->increment('stok');
        });

        return back()->with('success', 'Buku "' . $borrowing->book->judul . '" berhasil dikembalikan.');
    }
}
