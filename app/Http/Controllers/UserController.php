<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /** Daftar semua pengguna */
    public function index(Request $request)
    {
        $query = User::withCount('borrowings');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('dashboard.users.index', compact('users'));
    }

    /** Simpan pengguna baru */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'kelas'       => 'required|string|max:100',
            'username'    => 'required|string|max:100|unique:users',
            'email'       => 'required|email|max:255|unique:users',
            'no_telepon'  => 'required|string|max:20',
            'password'    => 'required|string|min:6|confirmed',
        ], [
            'nama.required'       => 'Nama wajib diisi.',
            'kelas.required'      => 'Kelas wajib diisi.',
            'username.required'   => 'Username wajib diisi.',
            'username.unique'     => 'Username sudah digunakan.',
            'email.required'      => 'Email wajib diisi.',
            'email.unique'        => 'Email sudah digunakan.',
            'no_telepon.required' => 'No. Telepon wajib diisi.',
            'password.required'   => 'Password wajib diisi.',
            'password.min'        => 'Password minimal 6 karakter.',
            'password.confirmed'  => 'Konfirmasi password tidak cocok.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /** Update data pengguna */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama'       => 'required|string|max:255',
            'kelas'      => 'required|string|max:100',
            'username'   => ['required', 'string', 'max:100', Rule::unique('users')->ignore($user->id)],
            'email'      => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'no_telepon' => 'required|string|max:20',
            'password'   => 'nullable|string|min:6|confirmed',
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'kelas.required'     => 'Kelas wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Username sudah digunakan.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah digunakan.',
            'no_telepon.required'=> 'No. Telepon wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /** Hapus pengguna */
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('users.index')->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        try {
            $user->delete();
            return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('users.index')->with('error', 'Pengguna tidak dapat dihapus (mungkin memiliki data terkait).');
        }
    }
}
