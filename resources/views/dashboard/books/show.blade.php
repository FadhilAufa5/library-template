<x-layout.dashboard :title="$book->judul">

    {{-- ══ Breadcrumb ════════════════════════════════════════ --}}
    <nav class="flex items-center gap-2 text-xs text-slate-400 mb-5" aria-label="breadcrumb">
        <a href="{{ route('catalog') }}" class="hover:text-slate-600 transition-colors no-underline">Katalog</a>
        <span>/</span>
        <span class="text-slate-600 font-medium truncate max-w-[200px]">{{ $book->judul }}</span>
    </nav>

    {{-- ══ Hero Card ══════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-6">
        <div class="flex flex-col lg:flex-row">

            {{-- Cover Buku --}}
            <div class="lg:w-72 xl:w-80 flex-shrink-0 border-r border-slate-100">
                <div class="relative h-64 lg:h-full min-h-[18rem] bg-gradient-to-br {{ $book->color }} overflow-hidden">
                    @if($book->image)
                        <img src="{{ Storage::url($book->image) }}" class="absolute inset-0 w-full h-full object-cover" alt="{{ $book->judul }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                    @else
                        {{-- Tekstur dekoratif --}}
                        <div class="absolute inset-0 opacity-10"
                             style="background-image: repeating-linear-gradient(45deg, #fff 0, #fff 1px, transparent 0, transparent 50%); background-size: 12px 12px;"></div>
                        {{-- Overlay bawah --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>

                        {{-- Ikon buku --}}
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6">
                            <div class="text-7xl mb-4 drop-shadow-lg" style="filter: drop-shadow(0 4px 12px rgba(0,0,0,.3))">📖</div>
                            <div class="text-white font-extrabold text-lg leading-tight drop-shadow-md text-center px-2"
                                 style="text-shadow: 0 2px 8px rgba(0,0,0,.4)">
                                {{ $book->judul }}
                            </div>
                            <div class="text-white/80 text-sm mt-1 drop-shadow">{{ $book->penulis }}</div>
                        </div>
                    @endif

                    {{-- Badge genre --}}
                    <span class="absolute top-4 left-4 bg-white/20 backdrop-blur-sm border border-white/30
                                 text-white text-[0.7rem] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                        {{ $book->genre }}
                    </span>

                    {{-- Stok badge --}}
                    <div class="absolute bottom-4 right-4">
                        @if($book->stok > 0)
                            <span class="bg-emerald-500 text-white text-[0.7rem] font-bold px-3 py-1 rounded-full shadow-lg">
                                ✅ {{ $book->stok }} Tersedia
                            </span>
                        @else
                            <span class="bg-red-500 text-white text-[0.7rem] font-bold px-3 py-1 rounded-full shadow-lg">
                                ❌ Stok Habis
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Info Buku --}}
            <div class="flex-1 p-6 lg:p-8 flex flex-col">
                <div class="flex-1">
                    {{-- Judul & Penulis --}}
                    <div class="mb-5">
                        <h1 class="text-2xl lg:text-3xl font-extrabold text-slate-900 leading-tight mb-2">
                            {{ $book->judul }}
                        </h1>
                        <p class="text-base text-slate-500 font-medium">
                            oleh <span class="text-slate-700 font-semibold">{{ $book->penulis }}</span>
                        </p>
                    </div>

                    {{-- Metadata grid --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                        <div class="bg-slate-50 rounded-xl p-3 text-center">
                            <div class="text-lg font-extrabold text-slate-900">{{ $book->tahun_terbit ?? '—' }}</div>
                            <div class="text-[0.7rem] text-slate-400 font-medium mt-0.5">Tahun Terbit</div>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-3 text-center">
                            <div class="text-lg font-extrabold text-slate-900">{{ $book->jumlah_halaman ? $book->jumlah_halaman . ' hlm' : '—' }}</div>
                            <div class="text-[0.7rem] text-slate-400 font-medium mt-0.5">Halaman</div>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-3 text-center">
                            <div class="text-lg font-extrabold text-slate-900">{{ $book->stok }}</div>
                            <div class="text-[0.7rem] text-slate-400 font-medium mt-0.5">Stok</div>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-3 text-center">
                            <div class="text-[0.8rem] font-extrabold text-slate-900 truncate">{{ $book->genre }}</div>
                            <div class="text-[0.7rem] text-slate-400 font-medium mt-0.5">Kategori</div>
                        </div>
                    </div>

                    {{-- Penerbit --}}
                    @if($book->penerbit)
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-5">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        Diterbitkan oleh <strong class="text-slate-700 ml-1">{{ $book->penerbit }}</strong>
                    </div>
                    @endif

                    {{-- Deskripsi --}}
                    @if($book->deskripsi)
                    <div class="mb-6">
                        <h2 class="text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-indigo-500" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="17" y1="10" x2="3" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/>
                                <line x1="21" y1="14" x2="3" y2="14"/><line x1="17" y1="18" x2="3" y2="18"/>
                            </svg>
                            Sinopsis
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $book->deskripsi }}</p>
                    </div>
                    @endif
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-wrap gap-3 pt-5 border-t border-slate-100">

                    {{-- Pinjam --}}
                    @if($sudahDipinjam)
                        <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-50 text-amber-700
                                     border border-amber-200 rounded-xl text-sm font-semibold">
                            📖 Sedang Kamu Pinjam
                        </span>
                    @elseif($book->stok > 0)
                        <form method="POST" action="{{ route('borrow') }}" id="form-borrow-detail">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <button type="submit" id="btn-borrow-detail"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 gradient-brand text-white
                                           font-bold text-sm rounded-xl border-0 cursor-pointer
                                           shadow-lg shadow-indigo-400/30 hover:shadow-indigo-500/40
                                           hover:-translate-y-0.5 transition-all duration-200">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                                </svg>
                                Pinjam Buku Ini
                            </button>
                        </form>
                    @else
                        <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-50 text-red-500
                                     border border-red-200 rounded-xl text-sm font-semibold">
                            ❌ Stok Habis
                        </span>
                    @endif

                    {{-- Favorit --}}
                    <form method="POST" action="{{ route('favorites.toggle', $book->id) }}" id="form-fav-detail">
                        @csrf
                        <button type="submit" id="btn-fav-detail"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold
                                       border cursor-pointer transition-all duration-200
                                       {{ $isFavorit
                                            ? 'bg-red-50 text-red-500 border-red-200 hover:bg-red-100'
                                            : 'bg-white text-slate-600 border-slate-200 hover:border-indigo-300 hover:text-indigo-600' }}">
                            {{ $isFavorit ? '❤️' : '🤍' }}
                            {{ $isFavorit ? 'Hapus dari Favorit' : 'Tambah ke Favorit' }}
                        </button>
                    </form>

                    {{-- Kembali ke katalog --}}
                    <a href="{{ route('catalog') }}" id="btn-back-catalog"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-100 text-slate-600
                              text-sm font-semibold rounded-xl hover:bg-slate-200 transition-colors no-underline">
                        ← Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ Rekomendasi Buku Sejenis ═══════════════════════════ --}}
    @if($rekomendasI->isNotEmpty())
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h2 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
            <span class="w-1 h-4 bg-indigo-500 rounded-full inline-block"></span>
            Buku Sejenis — {{ $book->genre }}
        </h2>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($rekomendasI as $rek)
            <a href="{{ route('books.show', $rek->id) }}" id="rek-card-{{ $rek->id }}"
               class="group block no-underline rounded-2xl border border-slate-100 overflow-hidden
                      hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/60 transition-all duration-300">

                {{-- Cover mini --}}
                <div class="relative aspect-[3/2] bg-gradient-to-br {{ $rek->color }} overflow-hidden">
                    @if($rek->image)
                        <img src="{{ Storage::url($rek->image) }}" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                    @else
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-3xl group-hover:scale-110 transition-transform duration-300">📖</span>
                        </div>
                    @endif
                    <span class="absolute top-2 right-2 bg-white/20 backdrop-blur-sm border border-white/20
                                 text-white text-[0.6rem] font-bold px-2 py-0.5 rounded-full">
                        {{ $rek->genre }}
                    </span>
                </div>

                {{-- Info --}}
                <div class="p-3">
                    <div class="text-[0.8125rem] font-bold text-slate-900 line-clamp-2 leading-snug mb-0.5
                                group-hover:text-indigo-600 transition-colors">
                        {{ $rek->judul }}
                    </div>
                    <div class="text-[0.7rem] text-slate-400">{{ $rek->penulis }}</div>
                    <div class="mt-2">
                        @if($rek->stok > 0)
                            <span class="text-[0.65rem] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                                {{ $rek->stok }} tersedia
                            </span>
                        @else
                            <span class="text-[0.65rem] font-semibold text-red-500 bg-red-50 px-2 py-0.5 rounded-full">
                                Habis
                            </span>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</x-layout.dashboard>
