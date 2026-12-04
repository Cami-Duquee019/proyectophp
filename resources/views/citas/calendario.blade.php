@extends('layouts.app')
@section('title', 'Calendario')
@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4"><div><p class="eyebrow">Agenda visual</p><h1 class="mt-2 text-3xl font-black">Calendario de citas</h1></div><a class="button" href="{{ route('citas.create') }}">+ Nueva cita</a></div>
    <section class="surface p-4 sm:p-6" data-calendar data-events-url="{{ route('citas.eventos') }}">
        <div class="calendar-toolbar mb-5">
            <div class="flex items-center gap-2"><button class="button secondary !min-h-10 !px-3" type="button" data-calendar-action="prev" aria-label="Anterior">←</button><button class="button secondary !min-h-10 !px-4" type="button" data-calendar-action="today">Hoy</button><button class="button secondary !min-h-10 !px-3" type="button" data-calendar-action="next" aria-label="Siguiente">→</button><h2 class="ml-2 text-lg font-black capitalize" data-calendar-label></h2></div>
            <div class="flex gap-1 rounded-full bg-rose-50 p-1"><button class="nav-link" type="button" data-calendar-action="view" data-calendar-view="month">Mes</button><button class="nav-link" type="button" data-calendar-action="view" data-calendar-view="week">Semana</button><button class="nav-link" type="button" data-calendar-action="view" data-calendar-view="day">Día</button></div>
        </div>
        <p class="mb-3 text-sm text-red-700" data-calendar-error role="alert"></p>
        <div class="calendar-grid grid-cols-7" data-calendar-grid></div>
    </section>
@endsection
