@extends('layouts.app')

@section('title', 'Resumen')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="eyebrow">Hola, {{ auth()->user()->name }}</p><h1 class="mt-2 text-3xl font-black">Tu spa, al día</h1><p class="mt-2 text-stone-500">Aquí tienes el resumen de las citas.</p></div>
        <a class="button" href="{{ route('citas.create') }}">+ Nueva cita</a>
    </div>
    <div class="mt-7 grid gap-4 sm:grid-cols-3">
        <article class="surface p-6"><p class="text-sm font-bold text-stone-500">Citas de hoy</p><p class="mt-2 text-4xl font-black text-rose-600">{{ $hoy }}</p></article>
        <article class="surface p-6"><p class="text-sm font-bold text-stone-500">Próximas citas</p><p class="mt-2 text-4xl font-black text-violet-600">{{ $proximas->count() }}</p></article>
        <article class="surface p-6"><p class="text-sm font-bold text-stone-500">Citas completadas</p><p class="mt-2 text-4xl font-black text-emerald-600">{{ $completadas }}</p></article>
    </div>
    <section class="surface mt-7 p-5 sm:p-7">
        <div class="mb-5 flex items-center justify-between gap-3"><h2 class="text-xl font-black">Lo que viene</h2><a class="font-bold text-rose-600" href="{{ route('citas.index') }}">Todas las citas →</a></div>
        @forelse ($proximas as $cita)
            <a href="{{ route('citas.show', $cita) }}" class="flex flex-wrap items-center justify-between gap-3 border-t border-rose-50 py-4 first:border-0">
                <span><strong class="block">{{ $cita->cliente }}</strong><span class="text-sm text-stone-500">{{ $cita->servicio_nombre }}</span></span>
                <span class="text-right text-sm font-bold text-rose-700">{{ $cita->inicio->translatedFormat('D j M · g:i a') }}<span class="block"><span class="status">{{ $cita->estado }}</span></span></span>
            </a>
        @empty
            <p class="rounded-2xl bg-rose-50 p-6 text-center text-stone-600">No tienes citas próximas. ¡Agenda una para consentirte!</p>
        @endforelse
    </section>
@endsection
