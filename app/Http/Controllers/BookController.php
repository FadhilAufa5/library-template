<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /** Halaman daftar semua buku (Admin view / Kelola Buku) */
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('dashboard.books.index', compact('books'));
    }

    /** Simpan buku baru */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer',
            'jumlah_halaman' => 'nullable|integer',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'color' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('books', 'public');
        }

        if (empty($validated['color'])) {
            $colors = ['indigo', 'blue', 'emerald', 'sky', 'cyan', 'violet', 'purple', 'fuchsia'];
            $validated['color'] = $colors[array_rand($colors)];
        }

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /** Update buku */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer',
            'jumlah_halaman' => 'nullable|integer',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'color' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $validated['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    /** Hapus buku */
    public function destroy(Book $book)
    {
        // jika ada pinjaman mungkin akan gagal karena foreign key,
        // tapi kita bisa asumsikan itu ditangani oleh foreign key constraint atau kita beri pesan error if gagal.
        try {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $book->delete();
            return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('books.index')->with('error', 'Buku tidak dapat dihapus (mungkin sedang dipinjam).');
        }
    }

    /** Halaman detail buku */
    public function show(Book $book)
    {
        $user = Auth::user();

        $sudahDipinjam = Borrowing::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->exists();

        $isFavorit = $user->favorites()
            ->where('book_id', $book->id)
            ->exists();

        // Buku lain dengan genre yang sama (rekomendasi)
        $rekomendasI = Book::where('genre', $book->genre)
            ->where('id', '!=', $book->id)
            ->take(4)
            ->get();

        return view('dashboard.books.show', compact(
            'book', 'sudahDipinjam', 'isFavorit', 'rekomendasI'
        ));
    }
}
