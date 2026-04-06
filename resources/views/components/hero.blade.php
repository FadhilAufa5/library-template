<section class="relative flex items-center justify-center min-h-[90vh] pb-24 pt-32 px-6 overflow-hidden" id="hero"
    aria-label="Hero section">
    {{-- Background Image & Gradient --}}
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-slate-900/40 mix-blend-multiply z-10"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent z-10"></div>
        <img src="{{ asset('pv2.jpg') }}" alt="Library Background"
            class="w-full h-full object-cover origin-center scale-105 animate-pulse-slow">
    </div>

    {{-- Content --}}
    <div class="relative z-20 max-w-4xl mx-auto text-center flex flex-col items-center">

        {{-- Badge --}}
        <div
            class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs font-bold tracking-[0.2em] uppercase px-5 py-2 rounded-full mb-8 shadow-2xl">
            <span class="w-2 h-2 rounded-full bg-indigo-400 animate-ping"></span>
            Selamat Datang di A'Library
        </div>

        {{-- Heading --}}
        <h1
            class="text-[clamp(2.5rem,6vw,4.5rem)] font-extrabold leading-[1.1] text-white tracking-tight mb-8 drop-shadow-2xl">
            Jelajahi Dunia Lebar<br>
            <span
                class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-300 via-sky-300 to-emerald-300">dalam
                Satu Genggaman</span>
        </h1>

        {{-- Description --}}
        <p class="text-lg md:text-xl text-slate-300 leading-relaxed max-w-2xl font-medium mb-12 drop-shadow-md">
            Temukan ribuan koleksi buku premium mulai dari fiksi, non-fiksi, hingga literatur akademik secara gratis,
            cepat, dan 24 jam penuh di mana saja.
        </p>

        {{-- CTA --}}
        <div class="flex flex-col sm:flex-row items-center gap-5 w-full sm:w-auto">
            <a href="#books"
                class="w-full sm:w-auto px-8 py-4 rounded-2xl text-base font-extrabold text-white bg-indigo-600 hover:bg-indigo-500 shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-1 transition-all duration-300 focus:ring-4 focus:ring-indigo-500/50 ring-offset-2 ring-offset-slate-900">
                Ayo Membaca!
            </a>

            <a href="#about"
                class="w-full sm:w-auto px-8 py-4 rounded-2xl text-base font-bold text-white bg-white/10 backdrop-blur-sm border border-white/20 hover:bg-white/20 hover:border-white/40 hover:-translate-y-1 transition-all duration-300 focus:ring-4 focus:ring-white/20">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>

    {{-- Decor --}}
    <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-slate-50 to-transparent z-20"></div>
</section>