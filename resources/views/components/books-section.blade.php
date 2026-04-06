@props(['books' => []])

<section class="py-24 px-6 bg-white relative" id="books" aria-label="Books catalog section">
    
    {{-- Delicate grid background --}}
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: linear-gradient(to right, #808080 1px, transparent 1px), linear-gradient(to bottom, #808080 1px, transparent 1px); background-size: 24px 24px;"></div>

    <div class="max-w-7xl mx-auto relative z-10">

        {{-- Section header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-sky-50 border border-sky-100 text-[0.7rem] font-extrabold tracking-widest uppercase text-sky-600 mb-4 w-max">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                    </svg>
                    Pilihan Editor
                </div>
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.15]">
                    Paling Banyak <span class="text-transparent bg-clip-text bg-gradient-to-br from-indigo-500 to-sky-500">Dicari Bulan Ini</span>
                </h2>
            </div>
            
            <a href="/login" id="view-all-books" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 shadow-md hover:shadow-lg hover:shadow-slate-900/20 hover:-translate-y-1 transition-all duration-300 w-full md:w-auto shrink-0">
                Jelajahi Katalog Penuh
                <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>

        {{-- Books grid --}}
        @if(count($books) > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6 lg:gap-8" role="list">
            @foreach(array_slice($books, 0, 8) as $index => $book) {{-- Limit to 8 items on landing page --}}
                <x-book-card
                    :title="$book['title']"
                    :author="$book['author']"
                    :genre="$book['genre']"
                    :color="$book['color']"
                    :image="$book['image'] ?? null"
                    :index="$index + 1"
                />
            @endforeach
        </div>
        @else
        <div class="p-12 text-center bg-slate-50 border border-slate-100 rounded-3xl">
            <p class="text-slate-500 font-medium pt-3 pb-3">Buku belum tersedia saat ini.</p>
        </div>
        @endif
        
    </div>
</section>
