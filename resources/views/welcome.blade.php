@extends('layouts.app')

@section('title', 'Manicura y pedicura')

@section('content')
    <section class="hero surface relative px-7 py-12 sm:px-12 sm:py-16">
        <div class="relative z-10 max-w-2xl">
            <p class="eyebrow">Tu momento, tu estilo</p>
            <h1 class="mt-4 text-4xl font-black leading-tight tracking-tight text-ink sm:text-6xl">Un detalle bonito empieza por ti.</h1>
            <p class="mt-5 max-w-xl text-lg leading-relaxed text-stone-600">Manicura, pedicura y diseños hechos con cariño por Chiqui. Regálate una pausa y sal con uñas que te hagan sonreír.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a class="button" href="{{ route('citas.create') }}">Reservar mi cita <span aria-hidden="true">→</span></a>
                @guest <a class="button secondary" href="{{ route('register') }}">Crear cuenta</a> @endguest
                @auth <a class="button secondary" href="{{ route('dashboard') }}">Ver mis citas</a> @endauth
            </div>
            <div class="mt-9 flex flex-wrap gap-x-7 gap-y-2 text-sm font-bold text-stone-600">
                <span>✦ Atención personalizada</span><span>✦ Productos de calidad</span><span>✦ Reserva en minutos</span>
            </div>
        </div>
        <div class="hero-orb" aria-hidden="true">✿</div>
    </section>

    <section class="mt-12">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div><p class="eyebrow">Nuestros servicios</p><h2 class="mt-2 text-3xl font-black">Un mimo para tus manos y pies</h2></div>
            <a class="font-extrabold text-rose-600 hover:text-rose-700" href="{{ route('citas.create') }}">Ver disponibilidad →</a>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (\App\Models\Cita::SERVICIOS as $servicio)
                <article class="surface p-6 transition hover:-translate-y-1">
                    <span class="mb-4 grid h-11 w-11 place-items-center rounded-2xl bg-rose-50 text-xl text-rose-600">♡</span>
                    <h3 class="text-lg font-extrabold">{{ $servicio['nombre'] }}</h3>
                    <div class="mt-3 flex justify-between text-sm text-stone-500"><span>{{ $servicio['minutos'] }} min</span><strong class="text-rose-600">${{ number_format($servicio['precio'], 0, ',', '.') }} COP</strong></div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="surface mt-12 flex flex-col items-start justify-between gap-5 bg-gradient-to-r from-rose-50 to-violet-50 p-7 sm:flex-row sm:items-center sm:p-9">
        <div><p class="eyebrow">Agenda sencilla</p><h2 class="mt-2 text-2xl font-black">Elige el servicio y la hora que te va mejor.</h2><p class="mt-2 text-stone-600">Te contactamos para confirmar los detalles de tu reserva.</p></div>
        <a class="button shrink-0" href="{{ route('citas.create') }}">Agendar ahora</a>
    </section>
@endsection
