<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} — A'Library</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 font-sans antialiased flex min-h-screen overflow-x-hidden">

    {{-- Mobile Overlay --}}
    <div id="sidebar-overlay"
        class="fixed inset-0 bg-slate-900/60 z-40 hidden md:hidden backdrop-blur-sm transition-opacity duration-300 opacity-0 relative">
    </div>

    <aside id="sidebar"
        class="w-60 bg-slate-900 text-slate-400 flex flex-col flex-shrink-0 min-h-screen fixed inset-y-0 left-0 z-50 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-300 ease-in-out">


        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-2.5 px-5 py-5 border-b border-slate-800 no-underline group">
            <div class="w-8 h-8 gradient-brand rounded-lg flex items-center justify-center flex-shrink-0
                        group-hover:shadow-lg group-hover:shadow-indigo-500/30 transition-shadow duration-300">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                </svg>
            </div>
            <span class="text-[1rem] font-extrabold text-white tracking-tight">A'<span
                    class="text-blue-400">Library</span></span>
        </a>


        <nav class="flex-1 py-4">
            <p class="text-[0.6875rem] font-bold tracking-widest uppercase text-slate-600 px-5 mt-2 mb-1">Menu</p>

            <a href="{{ route('dashboard') }}" id="sidebar-dashboard"
                class="flex items-center gap-2.5 px-5 py-2.5 text-sm font-medium transition-all duration-150 border-l-[3px] no-underline
                      {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-white border-indigo-500' : 'border-transparent text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                </svg>
                Beranda
            </a>

            <a href="{{ route('catalog') }}" id="sidebar-catalog"
                class="flex items-center gap-2.5 px-5 py-2.5 text-sm font-medium transition-all duration-150 border-l-[3px] no-underline
                      {{ request()->routeIs('catalog') ? 'bg-slate-800 text-white border-indigo-500' : 'border-transparent text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                </svg>
                Katalog Buku
            </a>

            <a href="{{ route('favorites') }}" id="sidebar-favorites"
                class="flex items-center gap-2.5 px-5 py-2.5 text-sm font-medium transition-all duration-150 border-l-[3px] no-underline
                      {{ request()->routeIs('favorites') ? 'bg-slate-800 text-white border-indigo-500' : 'border-transparent text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path
                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                </svg>
                Favorit Saya
            </a>

            @if(Auth::user()->role === 'admin')
            <a href="{{ route('books.index') }}" id="sidebar-books"
                class="flex items-center gap-2.5 px-5 py-2.5 text-sm font-medium transition-all duration-150 border-l-[3px] no-underline
                      {{ request()->routeIs('books.*') ? 'bg-slate-800 text-white border-indigo-500' : 'border-transparent text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                </svg>
                Kelola Buku
            </a>
            @endif

            @if(Auth::user()->role === 'admin')
            <a href="{{ route('users.index') }}" id="sidebar-users"
                class="flex items-center gap-2.5 px-5 py-2.5 text-sm font-medium transition-all duration-150 border-l-[3px] no-underline
                      {{ request()->routeIs('users.*') ? 'bg-slate-800 text-white border-indigo-500' : 'border-transparent text-slate-400 hover:bg-slate-800 hover:text-slate-200' }}">
                <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                Kelola Pengguna
            </a>
            @endif

            <p class="text-[0.6875rem] font-bold tracking-widest uppercase text-slate-600 px-5 mt-5 mb-1">Akun</p>

            <a href="/" id="sidebar-home"
                class="flex items-center gap-2.5 px-5 py-2.5 text-sm font-medium border-l-[3px] border-transparent text-slate-400 hover:bg-slate-800 hover:text-slate-200 transition-all duration-150 no-underline">
                <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    <polyline points="9 22 9 12 15 12 15 22" />
                </svg>
                Halaman Utama
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" id="sidebar-logout"
                    class="w-full flex items-center gap-2.5 px-5 py-2.5 text-sm font-medium border-l-[3px] border-transparent text-slate-400 hover:bg-red-950/40 hover:text-red-400 hover:border-red-500 transition-all duration-150 bg-transparent border-0 cursor-pointer text-left">
                    <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    Keluar
                </button>
            </form>
        </nav>

        {{-- User info --}}
        <div class="px-5 py-4 border-t border-slate-800">
            <div class="flex items-center gap-3">
                <div
                    class="w-8 h-8 rounded-full gradient-brand flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="text-sm font-semibold text-white truncate">{{ Auth::user()->nama }}</div>
                    <div class="text-xs text-slate-500 truncate">{{ Auth::user()->kelas }}</div>
                </div>
            </div>
        </div>
    </aside>


    <div class="flex-1 flex flex-col overflow-auto min-w-0">


        <div
            class="bg-white border-b border-slate-200 px-4 md:px-6 py-4 flex items-center justify-between sticky top-0 z-30 shadow-sm">
            <div class="flex items-center gap-3">
                <button id="dashboard-hamburger"
                    class="md:hidden p-2 -ml-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors focus:ring-2 focus:ring-indigo-500/30 outline-none">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-base md:text-lg font-bold text-slate-900 truncate max-w-[200px] sm:max-w-xs">
                    {{ $title ?? 'Dashboard' }}
                </h1>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-sm text-slate-500">Halo, <strong
                        class="text-slate-800">{{ Auth::user()->nama }}</strong> 👋</span>
            </div>
        </div>

        <div class="flex-1 p-6">
            {{-- Flash messages --}}
            @if(session('success'))
                <div
                    class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-3 mb-5 text-sm flex items-center gap-2">
                    <span>✅</span> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div
                    class="bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 mb-5 text-sm flex items-center gap-2">
                    <span>⚠️</span> {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const hamburger = document.getElementById('dashboard-hamburger');

            function toggleSidebar() {
                const isOpen = !sidebar.classList.contains('-translate-x-full');
                if (isOpen) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.remove('opacity-100');
                    overlay.classList.add('opacity-0');
                    setTimeout(() => overlay.classList.add('hidden'), 300);
                } else {
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.remove('hidden');
                    // Force reflow
                    void overlay.offsetWidth;
                    overlay.classList.remove('opacity-0');
                    overlay.classList.add('opacity-100');
                }
            }

            if (hamburger) hamburger.addEventListener('click', toggleSidebar);
            if (overlay) overlay.addEventListener('click', toggleSidebar);
        });
    </script>
</body>

</html>