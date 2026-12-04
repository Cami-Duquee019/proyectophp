<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Acceso') · Chiqui Nails</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-rose-50">
    <main class="page-wrap flex min-h-screen max-w-xl flex-col justify-center py-10">
        <a class="brand mb-6 justify-center" href="{{ route('home') }}">
            <span class="brand-icon">✿</span><span><span class="block text-xl">Chiqui Nails</span><span class="block text-center text-xs tracking-widest text-stone-500">NAIL SPA</span></span>
        </a>
        <section class="surface p-6 sm:p-10">
            @yield('content')
        </section>
        <p class="mt-5 text-center text-sm text-stone-500"><a class="font-bold text-rose-600" href="{{ route('home') }}">Volver al inicio</a></p>
    </main>
</body>
</html>
