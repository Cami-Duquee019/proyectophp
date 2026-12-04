<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#fffaf8">
    <title>@yield('title', 'Chiqui Nails') · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header sticky top-0 z-20">
        <div class="page-wrap flex min-h-[76px] flex-wrap items-center justify-between gap-3 py-3">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-icon" aria-hidden="true">✿</span>
                <span><span class="block text-base leading-tight">Chiqui Nails</span><span class="block text-xs font-semibold tracking-widest text-stone-500">NAIL SPA · BOGOTÁ</span></span>
            </a>
            @include('layouts.navigation')
        </div>
    </header>
    @if (session('status'))
        <div class="page-wrap"><div class="flash" role="status">{{ session('status') }}</div></div>
    @endif
    <main class="page-wrap py-8 md:py-12">
        @yield('content')
    </main>
    <footer class="border-t border-rose-100 bg-white/70 py-7 text-center text-sm text-stone-500">
        <p>Chiqui Nails · Un momento bonito para ti ✿</p>
    </footer>
</body>
</html>
