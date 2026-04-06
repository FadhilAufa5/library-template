@props([
    'title'  => '',
    'author' => '',
    'genre'  => '',
    'color'  => 'from-blue-400 to-indigo-600',
    'image'  => null,
    'index'  => 1,
])

<article class="group bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-100
                hover:-translate-y-2 hover:shadow-xl hover:shadow-slate-200/60
                transition-all duration-300 cursor-pointer"
         role="listitem" id="book-card-{{ $index }}">

    {{-- Cover --}}
    <div class="relative aspect-[3/4] overflow-hidden bg-gradient-to-br {{ $color }}">
        @if($image)
             <img src="{{ Storage::url($image) }}" class="absolute inset-0 w-full h-full object-cover">
             <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
        @else
            {{-- Gradient background --}}
            <div class="absolute inset-0 bg-gradient-to-br {{ $color }}"></div>

            {{-- Overlay --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent"></div>

            {{-- Cover content --}}
            <div class="relative z-10 h-full flex flex-col items-center justify-center text-center px-5">
                <div class="text-4xl mb-2 drop-shadow-md group-hover:scale-110 transition-transform duration-300">📖</div>
                <div class="text-[0.8rem] font-bold text-white leading-tight text-shadow" style="text-shadow:0 1px 3px rgba(0,0,0,.3);">
                    {{ $title }}
                </div>
            </div>
        @endif

        {{-- Genre badge --}}
        <span class="absolute z-10 top-2.5 right-2.5 bg-white/20 backdrop-blur-sm border border-white/30
                     text-white text-[0.675rem] font-semibold px-2 py-0.5 rounded-full">
            {{ $genre }}
        </span>
    </div>

    {{-- Info --}}
    <div class="px-4 pt-3.5 pb-4">
        <div class="text-sm font-bold text-slate-900 leading-snug line-clamp-2 mb-1">{{ $title }}</div>
        <div class="text-xs text-slate-400 font-medium">{{ $author }}</div>
    </div>
</article>
