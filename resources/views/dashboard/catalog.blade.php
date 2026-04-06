<x-layout.dashboard title="Katalog Buku">

    {{-- ══ Filter & Search Bar ══════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mb-5 p-5">
        <form method="GET" action="{{ route('catalog') }}" id="filter-form">

            <div class="flex flex-wrap gap-3 items-end">

                {{-- Search --}}
                <div class="flex-1 min-w-[200px]">
                    <label for="search-input"
                        class="block text-[0.75rem] font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">
                        🔍 Cari Judul / Penulis
                    </label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        <input id="search-input" type="text" name="search" value="{{ $search }}"
                            placeholder="Contoh: Harry Potter atau J.K. Rowling…"
                            class="w-full pl-9 pr-4 py-2.5 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none
                                      focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white">
                    </div>
                </div>

                {{-- Genre dropdown --}}
                <div class="min-w-[180px]">
                    <label for="genre-filter"
                        class="block text-[0.75rem] font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">
                        📂 Kategori
                    </label>
                    <select id="genre-filter" name="genre"
                        class="w-full px-4 py-2.5 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none bg-slate-50
                                   focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all cursor-pointer"
                        onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach($genres as $g)
                            <option value="{{ $g }}" {{ $genre === $g ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Sort By --}}
                <div class="min-w-[160px]">
                    <label for="sort-select"
                        class="block text-[0.75rem] font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">
                        ↕️ Urutkan
                    </label>
                    <select id="sort-select" name="sort"
                        class="w-full px-4 py-2.5 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none bg-slate-50
                                   focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all cursor-pointer"
                        onchange="this.form.submit()">
                        <option value="judul" {{ $sortBy === 'judul' ? 'selected' : '' }}>Judul</option>
                        <option value="penulis" {{ $sortBy === 'penulis' ? 'selected' : '' }}>Penulis</option>
                        <option value="genre" {{ $sortBy === 'genre' ? 'selected' : '' }}>Kategori</option>
                        <option value="stok" {{ $sortBy === 'stok' ? 'selected' : '' }}>Stok</option>
                    </select>
                </div>

                {{-- Direction toggle --}}
                <div class="min-w-[140px]">
                    <label for="dir-select" class="block text-[0.75rem] font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">
                        Arah
                    </label>
                    <select id="dir-select" name="dir"
                        class="w-full px-4 py-2.5 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none bg-slate-50
                                   focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all cursor-pointer"
                        onchange="this.form.submit()">
                        <option value="asc" {{ $sortDir === 'asc' ? 'selected' : '' }}>↑ Naik (A-Z)</option>
                        <option value="desc" {{ $sortDir === 'desc' ? 'selected' : '' }}>↓ Turun (Z-A)</option>
                    </select>
                </div>

                {{-- Submit button --}}
                <div>
                    <label
                        class="block text-[0.75rem] font-semibold text-slate-500 mb-1.5 uppercase tracking-wide opacity-0 select-none">-</label>
                    <button type="submit" id="btn-apply-filter"
                        class="px-5 py-2.5 gradient-brand text-white text-sm font-semibold rounded-xl border-0 cursor-pointer
                                   shadow-md shadow-indigo-300/30 hover:shadow-indigo-400/40 hover:-translate-y-0.5 transition-all duration-200">
                        Terapkan
                    </button>
                </div>

                {{-- Reset --}}
                @if($search || $genre || $sortBy !== 'judul' || $sortDir !== 'asc')
                    <div>
                        <label
                            class="block text-[0.75rem] font-semibold text-slate-500 mb-1.5 uppercase tracking-wide opacity-0 select-none">-</label>
                        <a href="{{ route('catalog') }}" id="btn-reset-filter" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-slate-100 text-slate-600 text-sm font-semibold rounded-xl
                                      hover:bg-slate-200 transition-colors no-underline">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="1 4 1 10 7 10" />
                                <path d="M3.51 15a9 9 0 1 0 .49-3.51" />
                            </svg>
                            Reset
                        </a>
                    </div>
                @endif
            </div>

            {{-- Info hasil filter --}}
            @if($search || $genre)
                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center gap-2 flex-wrap">
                    <span class="text-xs text-slate-500">Menampilkan <strong
                            class="text-slate-700">{{ $books->count() }}</strong> buku</span>
                    @if($search)
                        <span
                            class="inline-flex items-center gap-1 bg-indigo-50 text-indigo-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                            🔍 "{{ $search }}"
                            <a href="{{ route('catalog', array_merge(request()->except('search'), ['genre' => $genre, 'sort' => $sortBy, 'dir' => $sortDir])) }}"
                                class="ml-1 text-indigo-400 hover:text-indigo-700 no-underline">✕</a>
                        </span>
                    @endif
                    @if($genre)
                        <span
                            class="inline-flex items-center gap-1 bg-purple-50 text-purple-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                            📂 {{ $genre }}
                            <a href="{{ route('catalog', array_merge(request()->except('genre'), ['search' => $search, 'sort' => $sortBy, 'dir' => $sortDir])) }}"
                                class="ml-1 text-purple-400 hover:text-purple-700 no-underline">✕</a>
                        </span>
                    @endif
                </div>
            @endif

        </form>
    </div>

    {{-- ══ Form Pinjam by ID ══════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mb-5 p-6">
        <h2 class="text-sm font-bold text-slate-900 mb-1">🔖 Pinjam Buku berdasarkan ID</h2>
        <p class="text-xs text-slate-500 mb-4">Masukkan ID buku yang ingin kamu pinjam, atau klik tombol
            <strong>Pinjam</strong> langsung dari tabel.
        </p>

        <form method="POST" action="{{ route('borrow') }}" id="borrow-form" class="flex gap-3 items-end flex-wrap">
            @csrf
            <div class="flex-1 min-w-[200px]">
                <label for="book_id" class="block text-[0.8125rem] font-semibold text-slate-700 mb-1.5">ID Buku</label>
                <input type="number" id="book_id" name="book_id" min="1" required placeholder="Contoh: 3"
                    class="w-full px-4 py-2.5 border-[1.5px] border-slate-200 rounded-xl text-sm outline-none
                              focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all bg-slate-50 focus:bg-white">
            </div>
            <button type="submit" id="submit-borrow"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white gradient-brand
                           shadow-md shadow-indigo-300/30 hover:shadow-indigo-400/40 hover:-translate-y-0.5 transition-all duration-200 border-0 cursor-pointer">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                </svg>
                Pinjam Sekarang
            </button>
        </form>
    </div>

    {{-- ══ Tabel Katalog ══════════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">📚 Semua Koleksi Buku</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $books->count() }} buku ditemukan
                    @if($search || $genre) · klik ✕ pada tag filter untuk menghapus @endif
                </p>
            </div>
        </div>

        @if($books->isEmpty())
            <div class="text-center py-16 px-6 text-slate-400">
                <div class="text-5xl mb-3">📭</div>
                <p class="text-[0.9375rem] font-semibold text-slate-600 mb-1">Tidak ada buku yang cocok</p>
                <p class="text-sm">Coba ubah kata kunci atau hapus filter yang aktif.</p>
                <a href="{{ route('catalog') }}"
                    class="inline-block mt-4 text-indigo-500 font-semibold hover:text-indigo-600 text-sm">
                    Tampilkan semua buku
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr
                            class="text-left text-[0.7rem] uppercase tracking-wider text-slate-400 border-b border-slate-200">
                            <th class="px-6 py-3">ID</th>
                            <th class="px-6 py-3">Judul</th>
                            <th class="px-6 py-3">Penulis</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Stok</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($books as $book)
                                    <tr class="hover:bg-slate-50/70 transition-all duration-200 group">

                                        {{-- ID --}}
                                        <td class="px-6 py-4">
                                            <button onclick="document.getElementById('book_id').value='{{ $book->id }}';"
                                                class="text-xs font-semibold px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-600 hover:bg-indigo-100 transition">
                                                #{{ $book->id }}
                                            </button>
                                        </td>

                                        {{-- Judul --}}
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                @if($book->image)
                                                    <div class="w-10 h-10 rounded-lg overflow-hidden flex-shrink-0 shadow-sm border border-slate-200">
                                                        <img src="{{ Storage::url($book->image) }}" class="w-full h-full object-cover">
                                                    </div>
                                                @else
                                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 bg-{{ $book->color ?? 'indigo' }}-100 text-{{ $book->color ?? 'indigo' }}-600 font-bold shadow-sm">
                                                        {{ strtoupper(substr($book->judul, 0, 1)) }}
                                                    </div>
                                                @endif
                                                <a href="{{ route('books.show', $book->id) }}" class="font-bold text-slate-800 hover:text-indigo-600 transition">
                                                    {{ $book->judul }}
                                                </a>
                                            </div>
                                        </td>

                                        {{-- Penulis --}}
                                        <td class="px-6 py-4 text-slate-500">
                                            {{ $book->penulis }}
                                        </td>

                                        {{-- Genre --}}
                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-indigo-50 text-indigo-600">
                                                {{ $book->genre }}
                                            </span>
                                        </td>

                                        {{-- Stok --}}
                                        <td class="px-6 py-4">
                                            @if($book->stok > 0)
                                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-600">
                                                    {{ $book->stok }} tersedia
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-red-50 text-red-500">
                                                    Habis
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Aksi --}}
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2 flex-wrap">

                                                {{-- Pinjam --}}
                                                @if(in_array($book->id, $dipinjam))
                                                    <span class="px-3 py-1 text-xs rounded-full bg-amber-50 text-amber-600 font-medium">
                                                        Dipinjam
                                                    </span>
                                                @elseif($book->stok > 0)
                                                    <form method="POST" action="{{ route('borrow') }}">
                                                        @csrf
                                                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                                                        <button
                                                            class="px-3 py-1 text-xs rounded-full bg-indigo-600 text-white font-medium hover:bg-indigo-500 transition">
                                                            Pinjam
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="px-3 py-1 text-xs rounded-full bg-red-50 text-red-500 font-medium">
                                                        Habis
                                                    </span>
                                                @endif

                                                {{-- Favorit --}}
                                                <form method="POST" action="{{ route('favorites.toggle', $book->id) }}">
                                                    @csrf
                                                    <button
                                                        class="px-3 py-1 text-xs rounded-full border transition
                                                                {{ in_array($book->id, $favoritIds)
                            ? 'bg-red-50 text-red-500 border-red-200 hover:bg-red-100'
                            : 'bg-white text-slate-500 border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}">
                                                        {{ in_array($book->id, $favoritIds) ? '❤️' : '🤍' }}
                                                    </button>
                                                </form>

                                                {{-- Detail --}}
                                                <a href="{{ route('books.show', $book->id) }}"
                                                    class="px-3 py-1 text-xs rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                                                    Detail
                                                </a>


                                            </div>
                                        </td>
                                    </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</x-layout.dashboard>