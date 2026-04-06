<nav class="sticky top-0 z-50 glass border-b border-slate-200/80" role="navigation" aria-label="Main navigation">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">

        {{-- Logo --}}
        <a href="/" class="flex items-center gap-2.5 text-decoration-none group" id="navbar-logo">
            <div
                class="w-8 h-8 gradient-brand rounded-lg flex items-center justify-center shadow-sm flex-shrink-0 group-hover:shadow-indigo-300/50 group-hover:shadow-lg transition-shadow duration-300">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                </svg>
            </div>
            <span class="text-[1.1rem] font-bold tracking-tight text-slate-900">
                A'<span class="text-blue-500">Library</span>
            </span>
        </a>

        {{-- Hamburger (mobile) --}}
        <button class="flex sm:hidden flex-col gap-[5px] cursor-pointer bg-transparent border-0 p-1" id="hamburger"
            aria-label="Toggle menu" aria-expanded="false">
            <span class="block w-[22px] h-[2px] bg-slate-500 rounded-sm transition-all"></span>
            <span class="block w-[22px] h-[2px] bg-slate-500 rounded-sm transition-all"></span>
            <span class="block w-[22px] h-[2px] bg-slate-500 rounded-sm transition-all"></span>
        </button>

        {{-- Nav links --}}
        <div class="hidden sm:flex items-center gap-1" id="navbar-nav" role="menubar">
            <a href="#"
                class="px-4 py-2 rounded-lg text-sm font-medium text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition-all duration-150"
                id="nav-home" role="menuitem">Beranda</a>
            <a href="#books"
                class="px-4 py-2 rounded-lg text-sm font-medium text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition-all duration-150"
                id="nav-catalog" role="menuitem">Katalog</a>
            @auth
                <a href="{{ route('dashboard') }}"
                    class="ml-2 px-4 py-2 rounded-lg text-sm font-semibold text-white gradient-brand shadow-md shadow-indigo-300/40 hover:shadow-indigo-400/50 hover:-translate-y-0.5 transition-all duration-200"
                    id="nav-dashboard" role="menuitem">Dashboard</a>
            @else
                <a href="{{ route('login') }}"
                    class="ml-2 px-4 py-2 rounded-lg text-sm font-semibold text-white gradient-brand shadow-md shadow-indigo-300/40 hover:shadow-indigo-400/50 hover:-translate-y-0.5 transition-all duration-200"
                    id="nav-login" role="menuitem">Masuk</a>
            @endauth
        </div>
    </div>

    {{-- Mobile menu --}}
    <div class="sm:hidden hidden px-6 pb-4 pt-2 bg-white border-t border-slate-100 flex-col gap-1"
        id="navbar-nav-mobile">
        <a href="#" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">Beranda</a>
        <a href="#books"
            class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">Katalog</a>
        @auth
            <a href="{{ route('dashboard') }}"
                class="block px-3 py-2 rounded-lg text-sm font-semibold text-blue-600 hover:bg-blue-50">Dashboard</a>
        @else
            <a href="{{ route('login') }}"
                class="block px-3 py-2 rounded-lg text-sm font-semibold text-blue-600 hover:bg-blue-50">Masuk</a>
        @endauth
    </div>
</nav>