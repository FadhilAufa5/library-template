<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Update status terlambat secara bulk (lebih efisien)
        Borrowing::where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->where('tanggal_kembali', '<', now()->toDateString())
            ->update(['status' => 'terlambat']);

        // Ambil pinjaman aktif (dipinjam + terlambat)
        $pinjamAktif = Borrowing::with('book')
            ->where('user_id', $user->id)
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->orderBy('tanggal_kembali')
            ->get();

        $riwayat = Borrowing::with('book')
            ->where('user_id', $user->id)
            ->where('status', 'dikembalikan')
            ->latest()
            ->take(5)
            ->get();

        $favorit = $user->favorites()->get();

        $stats = [
            'aktif' => $pinjamAktif->count(),
            'dikembalikan' => Borrowing::where('user_id', $user->id)
                ->where('status', 'dikembalikan')->count(),
            'favorit' => $favorit->count(),
        ];

        return view('dashboard.index', compact('pinjamAktif', 'riwayat', 'favorit', 'stats'));
    }
}
