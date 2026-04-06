<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description ?? 'Perpustakaan Digital — Temukan ribuan koleksi buku terbaik kami.' }}">
    <title>{{ $title ?? 'Perpustakaan Digital — Beranda' }}</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">

    {{ $slot }}

    <script>
        const hamburger = document.getElementById('hamburger');
        const mobileNav = document.getElementById('navbar-nav-mobile');
        if (hamburger && mobileNav) {
            hamburger.addEventListener('click', () => {
                mobileNav.classList.toggle('hidden');
                mobileNav.classList.toggle('flex');
                const isOpen = !mobileNav.classList.contains('hidden');
                hamburger.setAttribute('aria-expanded', isOpen);
            });
        }
    </script>
</body>
</html>
