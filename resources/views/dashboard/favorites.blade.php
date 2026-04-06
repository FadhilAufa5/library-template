<x-layout.dashboard title="Favorit Saya">

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <div>
                <h2 class="text-sm font-bold text-slate-900">❤️ Buku Favorit Saya</h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ $favorites->count() }} buku dalam daftar favorit</p>
            </div>
            <a href="{{ route('catalog') }}" id="btn-ke-katalog"
               class="inline-flex items-center gap-1.5 px-4 py-2 gradient-brand text-white text-xs font-semibold rounded-lg no-underline hover:opacity-90 hover:-translate-y-px transition-all duration-200">
                Jelajahi Katalog
            </a>
        </div>

        @if($favorites->isEmpty())
            <div class="text-center py-16 px-6 text-slate-400">
                <div class="text-5xl mb-3">💔</div>
                <p class="text-[0.9375rem] font-semibold text-slate-600 mb-1">Belum ada buku favorit</p>
                <p class="text-sm">Pergi ke <a href="{{ route('catalog') }}" class="text-indigo-500 font-semibold hover:text-indigo-600">Katalog</a> dan tambahkan buku ke favorit kamu.</p>
            </div>
        @else
            <div class="p-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach($favorites as $book)
                    <div id="fav-card-{{ $book->id }}"
                         class="group bg-white rounded-2xl border border-slate-100 overflow-hidden hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/60 transition-all duration-300">

                        {{-- Cover --}}
                        <div class="relative aspect-[3/4] overflow-hidden bg-gradient-to-br {{ $book->color }}">
                            @if($book->image)
                                <img src="{{ Storage::url($book->image) }}" class="absolute inset-0 w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                            @else
                                <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent"></div>
                                <div class="relative z-10 h-full flex flex-col items-center justify-center text-center px-4">
                                    <div class="text-3xl mb-2 drop-shadow group-hover:scale-110 transition-transform duration-300">📖</div>
                                    <div class="text-[0.75rem] font-bold text-white leading-tight" style="text-shadow:0 1px 3px rgba(0,0,0,.3);">
                                        {{ $book->judul }}
                                    </div>
                                </div>
                            @endif
                            <span class="absolute z-10 top-2 right-2 bg-white/20 backdrop-blur-sm border border-white/30 text-white text-[0.65rem] font-semibold px-2 py-0.5 rounded-full">
                                {{ $book->genre }}
                            </span>
                        </div>

                        {{-- Info --}}
                        <div class="px-3 pt-3 pb-3.5">
                            <div class="text-[0.8125rem] font-bold text-slate-900 line-clamp-2 leading-snug mb-0.5">{{ $book->judul }}</div>
                            <div class="text-[0.7rem] text-slate-400 mb-3">{{ $book->penulis }}</div>

                            <div class="flex gap-1.5">
                                {{-- Hapus favorit --}}
                                <form method="POST" action="{{ route('favorites.toggle', $book->id) }}" class="flex-1">
                                    @csrf
                                    <button type="submit" id="remove-fav-{{ $book->id }}"
                                            class="w-full py-1.5 bg-red-50 text-red-500 border border-red-200 border-solid text-[0.7rem] font-semibold rounded-lg cursor-pointer hover:bg-red-100 transition-colors flex items-center justify-center gap-1">
                                        🗑️ Hapus
                                    </button>
                                </form>
                                {{-- Pinjam --}}
                                <form method="POST" action="{{ route('borrow') }}" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                                    <button type="submit" id="borrow-fav-{{ $book->id }}"
                                            class="w-full py-1.5 gradient-brand text-white text-[0.7rem] font-semibold rounded-lg border-0 cursor-pointer hover:opacity-90 transition-opacity flex items-center justify-center gap-1">
                                        📖 Pinjam
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</x-layout.dashboard>
