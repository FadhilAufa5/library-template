<section class="py-24 px-6 bg-slate-50 relative overflow-hidden" id="about" aria-label="About section">
    
    {{-- Decorative Background Elements --}}
    <div class="absolute top-0 right-0 -translate-y-12 translate-x-1/3 w-96 h-96 bg-indigo-200/40 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 translate-y-1/3 -translate-x-1/3 w-[30rem] h-[30rem] bg-sky-200/30 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center relative z-10">

        {{-- Visual Panel --}}
        <div class="relative rounded-3xl overflow-hidden aspect-[4/3] shadow-2xl shadow-indigo-900/10 group transform hover:scale-[1.02] transition-transform duration-500">
            <img src="{{ asset('p v.jpeg') }}" alt="A'Library Interior" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
            <div class="absolute inset-0 bg-gradient-to-tr from-indigo-900/30 to-transparent"></div>
            
            {{-- Floating stricture --}}
            <div class="absolute bottom-8 left-8 bg-white/90 backdrop-blur-md p-5 rounded-2xl shadow-xl flex items-center gap-4 animate-bounce-slow">
                <div class="w-12 h-12 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Koleksi</p>
                    <p class="text-xl font-extrabold text-slate-900">10k+ Buku</p>
                </div>
            </div>
        </div>

        {{-- Text Content --}}
        <div class="flex flex-col justify-center">
            
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-indigo-50 border border-indigo-100 text-[0.7rem] font-extrabold tracking-widest uppercase text-indigo-600 mb-6 w-max">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                </span>
                Tentang A'Library
            </div>

            <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.15] mb-6">
                Evolusi Membaca di<br>Era Konsep Digital
            </h2>

            <div class="space-y-5 text-base text-slate-600 font-medium leading-relaxed mb-10">
                <p>
                    A'Library bukan sekadar ruang baca, melainkan portal menuju jutaan inspirasi. Sejak didirikan, kami mendedikasikan platform ini untuk menghilangkan batasan ruang dan waktu dalam mengakses ilmu.
                </p>
                <p>
                    Beragam pilihan dari fiksi terbaik, referensi akademik revolusioner, hingga sejarah legendaris disusun kuratif khusus untuk Anda.
                </p>
            </div>

            {{-- Feature list grid --}}
            <div class="grid sm:grid-cols-2 gap-x-6 gap-y-4">
                @foreach([
                    ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'text' => 'Akses 24/7 Tanpa Batas'],
                    ['icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'text' => 'Koleksi Update Rutin'],
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'text' => '100% Gratis & Aman'],
                    ['icon' => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z', 'text' => 'Dukungan Multi-Device']
                ] as $feat)
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 shadow-sm flex items-center justify-center text-indigo-500 shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feat['icon'] }}"/>
                            </svg>
                        </div>
                        <span class="text-sm font-bold text-slate-700">{{ $feat['text'] }}</span>
                    </div>
                @endforeach
            </div>

        </div>

    </div>
</section>