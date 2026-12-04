@extends('layouts.app')
@section('title', 'Detalle de cita')
@section('content')
    <div class="mx-auto max-w-3xl">
        <a class="font-bold text-rose-700" href="{{ route('citas.index') }}">← Volver a citas</a>
        <section class="surface mt-5 p-6 sm:p-9">
            <div class="flex flex-wrap items-start justify-between gap-3"><div><p class="eyebrow">Detalle de reserva</p><h1 class="mt-2 text-3xl font-black">{{ $cita->cliente }}</h1></div><span class="status">{{ $cita->estado }}</span></div>
            <dl class="mt-7 grid gap-5 sm:grid-cols-2">
                <div><dt class="text-sm font-bold text-stone-500">Servicio</dt><dd class="mt-1 font-extrabold">{{ $cita->servicio_nombre }}</dd></div>
                <div><dt class="text-sm font-bold text-stone-500">Fecha y hora</dt><dd class="mt-1 font-extrabold">{{ $cita->inicio->translatedFormat('l d \d\e F · H:i') }}</dd></div>
                <div><dt class="text-sm font-bold text-stone-500">Teléfono</dt><dd class="mt-1">{{ $cita->telefono }}</dd></div>
                <div><dt class="text-sm font-bold text-stone-500">Correo</dt><dd class="mt-1">{{ $cita->correo ?: 'No indicado' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-sm font-bold text-stone-500">Notas</dt><dd class="mt-1 whitespace-pre-line">{{ $cita->notas ?: 'Sin notas' }}</dd></div>
            </dl>
            <div class="mt-8 flex flex-wrap gap-3">
                @can('update', $cita)<a class="button" href="{{ route('citas.edit', $cita) }}">Editar cita</a>@endcan
                @can('delete', $cita)
                    <form method="POST" action="{{ route('citas.destroy', $cita) }}" onsubmit="return confirm('¿Cancelar esta cita?')">@csrf @method('DELETE')<button class="button danger" type="submit">Cancelar cita</button></form>
                @endcan
            </div>
        </section>
    </div>
@endsection
