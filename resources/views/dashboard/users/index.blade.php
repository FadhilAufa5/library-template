<x-layout.dashboard title="Kelola Pengguna">

    {{-- Header + tombol tambah --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900">👤 Kelola Pengguna</h2>
            <p class="text-slate-500 text-sm mt-0.5">Daftar seluruh pengguna yang terdaftar di sistem.</p>
        </div>
        <button id="btn-add-user"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-white gradient-brand hover:opacity-90 hover:-translate-y-px transition-all shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Pengguna
        </button>
    </div>

    {{-- Search bar --}}
    <form method="GET" action="{{ route('users.index') }}" class="mb-5">
        <div class="relative max-w-sm">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none"
                stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <circle cx="11" cy="11" r="8" /><path d="m21 21-4.35-4.35" />
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, username, email..."
                id="input-search-user"
                class="w-full pl-9 pr-4 py-2.5 text-sm border border-slate-200 rounded-xl bg-white text-slate-800 placeholder-slate-400
                       focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 transition-all" />
        </div>
    </form>

    {{-- Tabel Pengguna --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="text-left px-6 py-3.5 text-[0.7rem] uppercase tracking-wider text-slate-400 font-bold">#</th>
                        <th class="text-left px-6 py-3.5 text-[0.7rem] uppercase tracking-wider text-slate-400 font-bold">Nama</th>
                        <th class="text-left px-6 py-3.5 text-[0.7rem] uppercase tracking-wider text-slate-400 font-bold">Kelas</th>
                        <th class="text-left px-6 py-3.5 text-[0.7rem] uppercase tracking-wider text-slate-400 font-bold">Username</th>
                        <th class="text-left px-6 py-3.5 text-[0.7rem] uppercase tracking-wider text-slate-400 font-bold">Email</th>
                        <th class="text-left px-6 py-3.5 text-[0.7rem] uppercase tracking-wider text-slate-400 font-bold">No. Telp</th>
                        <th class="text-left px-6 py-3.5 text-[0.7rem] uppercase tracking-wider text-slate-400 font-bold">Pinjaman</th>
                        <th class="text-left px-6 py-3.5 text-[0.7rem] uppercase tracking-wider text-slate-400 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors group" id="user-row-{{ $user->id }}">
                            <td class="px-6 py-3.5 text-slate-400 font-semibold text-xs">#{{ $user->id }}</td>
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full gradient-brand flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                                    </div>
                                    <span class="font-semibold text-slate-900">{{ $user->nama }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="inline-block bg-indigo-50 text-indigo-600 text-[0.7rem] font-semibold px-2.5 py-0.5 rounded-full">
                                    {{ $user->kelas }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-slate-500 font-mono text-xs">{{ $user->username }}</td>
                            <td class="px-6 py-3.5 text-slate-500 text-xs">{{ $user->email }}</td>
                            <td class="px-6 py-3.5 text-slate-500 text-xs">{{ $user->no_telepon }}</td>
                            <td class="px-6 py-3.5">
                                <span class="inline-block bg-slate-100 text-slate-600 text-[0.7rem] font-semibold px-2.5 py-0.5 rounded-full">
                                    {{ $user->borrowings_count }} pinjaman
                                </span>
                            </td>
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-2">
                                    {{-- Edit --}}
                                    <button type="button"
                                        class="btn-edit-user p-1.5 rounded-lg bg-blue-50 text-blue-500 hover:bg-blue-100 transition-colors"
                                        title="Edit"
                                        data-id="{{ $user->id }}"
                                        data-nama="{{ $user->nama }}"
                                        data-kelas="{{ $user->kelas }}"
                                        data-username="{{ $user->username }}"
                                        data-email="{{ $user->email }}"
                                        data-no_telepon="{{ $user->no_telepon }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-5m-1.414-9.414a2 2 0 1 1 2.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    {{-- Delete --}}
                                    @if($user->id !== auth()->id())
                                        <button type="button"
                                            class="btn-delete-user p-1.5 rounded-lg bg-red-50 text-red-400 hover:bg-red-100 transition-colors"
                                            title="Hapus"
                                            data-id="{{ $user->id }}"
                                            data-nama="{{ $user->nama }}">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6l-1 14H6L5 6"></path>
                                                <path d="M10 11v6M14 11v6"></path>
                                                <path d="M9 6V4h6v2"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-14 text-slate-400">
                                <div class="text-5xl mb-3">👥</div>
                                <p class="text-sm">Belum ada pengguna yang ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    {{-- ══════════════════════════════════════════════
         MODAL: Tambah Pengguna
    ══════════════════════════════════════════════ --}}
    <div id="modal-add-user" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="modal-backdrop absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <div class="modal-box relative bg-white rounded-2xl shadow-2xl w-full max-w-lg z-10 transform transition-all duration-200 scale-95 opacity-0">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">➕ Tambah Pengguna Baru</h3>
                <button class="modal-close-add p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form method="POST" action="{{ route('users.store') }}" class="px-6 py-5 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap <span class="text-red-400">*</span></label>
                        <input type="text" name="nama" id="add-nama" placeholder="Nama lengkap..." required
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kelas <span class="text-red-400">*</span></label>
                        <input type="text" name="kelas" id="add-kelas" placeholder="XII RPL 1..." required
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">No. Telepon <span class="text-red-400">*</span></label>
                        <input type="text" name="no_telepon" id="add-no_telepon" placeholder="08xxxxxxxxxx..." required
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Username <span class="text-red-400">*</span></label>
                        <input type="text" name="username" id="add-username" placeholder="username..." required
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email <span class="text-red-400">*</span></label>
                        <input type="email" name="email" id="add-email" placeholder="email@example.com..." required
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Password <span class="text-red-400">*</span></label>
                        <input type="password" name="password" id="add-password" placeholder="Min. 6 karakter..." required
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Konfirmasi Password <span class="text-red-400">*</span></label>
                        <input type="password" name="password_confirmation" id="add-password_confirmation" placeholder="Ulangi password..." required
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                </div>

                {{-- Validation errors --}}
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-xs text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="flex justify-end gap-2.5 pt-2">
                    <button type="button" class="modal-close-add px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                        Batal
                    </button>
                    <button type="submit" id="btn-submit-add-user"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white gradient-brand hover:opacity-90 transition-all shadow-sm">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         MODAL: Edit Pengguna
    ══════════════════════════════════════════════ --}}
    <div id="modal-edit-user" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="modal-backdrop absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <div class="modal-box relative bg-white rounded-2xl shadow-2xl w-full max-w-lg z-10 transform transition-all duration-200 scale-95 opacity-0">
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">✏️ Edit Pengguna</h3>
                <button class="modal-close-edit p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="form-edit-user" method="POST" action="" class="px-6 py-5 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap <span class="text-red-400">*</span></label>
                        <input type="text" name="nama" id="edit-nama" placeholder="Nama lengkap..." required
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Kelas <span class="text-red-400">*</span></label>
                        <input type="text" name="kelas" id="edit-kelas" placeholder="XII RPL 1..." required
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">No. Telepon <span class="text-red-400">*</span></label>
                        <input type="text" name="no_telepon" id="edit-no_telepon" placeholder="08xxxxxxxxxx..." required
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Username <span class="text-red-400">*</span></label>
                        <input type="text" name="username" id="edit-username" placeholder="username..." required
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email <span class="text-red-400">*</span></label>
                        <input type="email" name="email" id="edit-email" placeholder="email@example.com..." required
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Password Baru <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <input type="password" name="password" id="edit-password" placeholder="Kosongkan jika tidak diubah..."
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="edit-password_confirmation" placeholder="Ulangi password baru..."
                            class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-slate-50 text-slate-800 placeholder-slate-400
                                   focus:outline-none focus:ring-2 focus:ring-indigo-400/40 focus:border-indigo-400 focus:bg-white transition-all" />
                    </div>
                </div>

                <div class="flex justify-end gap-2.5 pt-2">
                    <button type="button" class="modal-close-edit px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white gradient-brand hover:opacity-90 transition-all shadow-sm">
                        Perbarui
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         MODAL: Konfirmasi Hapus
    ══════════════════════════════════════════════ --}}
    <div id="modal-delete-user" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="modal-backdrop absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <div class="modal-box relative bg-white rounded-2xl shadow-2xl w-full max-w-sm z-10 transform transition-all duration-200 scale-95 opacity-0 text-center p-8">
            <div class="w-14 h-14 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                </svg>
            </div>
            <h3 class="text-base font-bold text-slate-900 mb-1">Hapus Pengguna?</h3>
            <p class="text-sm text-slate-500 mb-6">Akun <strong id="delete-user-name" class="text-slate-700"></strong> akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan.</p>
            <form id="form-delete-user" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="flex gap-3">
                    <button type="button" class="modal-close-delete flex-1 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-red-500 hover:bg-red-600 transition-colors">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         JavaScript: Modal Logic
    ══════════════════════════════════════════════ --}}
    <script>
        function openModal(modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            requestAnimationFrame(() => {
                modal.querySelector('.modal-box').classList.remove('scale-95', 'opacity-0');
                modal.querySelector('.modal-box').classList.add('scale-100', 'opacity-100');
            });
        }

        function closeModal(modal) {
            const box = modal.querySelector('.modal-box');
            box.classList.add('scale-95', 'opacity-0');
            box.classList.remove('scale-100', 'opacity-100');
            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }, 200);
        }

        document.addEventListener('DOMContentLoaded', function () {
            const addModal    = document.getElementById('modal-add-user');
            const editModal   = document.getElementById('modal-edit-user');
            const deleteModal = document.getElementById('modal-delete-user');

            // ── Open Add Modal ──
            document.getElementById('btn-add-user').addEventListener('click', () => openModal(addModal));
            addModal.querySelectorAll('.modal-close-add, .modal-backdrop').forEach(el =>
                el.addEventListener('click', () => closeModal(addModal))
            );

            // ── Open Edit Modal ──
            document.querySelectorAll('.btn-edit-user').forEach(btn => {
                btn.addEventListener('click', function () {
                    const d = this.dataset;
                    document.getElementById('edit-nama').value        = d.nama;
                    document.getElementById('edit-kelas').value       = d.kelas;
                    document.getElementById('edit-username').value    = d.username;
                    document.getElementById('edit-email').value       = d.email;
                    document.getElementById('edit-no_telepon').value  = d.no_telepon;
                    document.getElementById('edit-password').value    = '';
                    document.getElementById('edit-password_confirmation').value = '';
                    document.getElementById('form-edit-user').action = `/dashboard/users/${d.id}`;
                    openModal(editModal);
                });
            });
            editModal.querySelectorAll('.modal-close-edit, .modal-backdrop').forEach(el =>
                el.addEventListener('click', () => closeModal(editModal))
            );

            // ── Open Delete Modal ──
            document.querySelectorAll('.btn-delete-user').forEach(btn => {
                btn.addEventListener('click', function () {
                    document.getElementById('delete-user-name').textContent = this.dataset.nama;
                    document.getElementById('form-delete-user').action = `/dashboard/users/${this.dataset.id}`;
                    openModal(deleteModal);
                });
            });
            deleteModal.querySelectorAll('.modal-close-delete, .modal-backdrop').forEach(el =>
                el.addEventListener('click', () => closeModal(deleteModal))
            );

            // ── Auto-open add modal if validation errors ──
            @if ($errors->any())
                openModal(addModal);
            @endif
        });
    </script>

</x-layout.dashboard>
