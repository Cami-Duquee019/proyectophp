@extends('layouts.app')
@section('title', 'Citas')
@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="eyebrow">Gestión de agenda</p><h1 class="mt-2 text-3xl font-black">Citas</h1><p class="mt-2 text-stone-500">Consulta y administra tus reservas.</p></div>
        <div class="flex gap-2"><a class="button secondary" href="{{ route('citas.calendario') }}">Calendario</a><a class="button" href="{{ route('citas.create') }}">+ Agendar</a></div>
    </div>
    <form class="surface mt-6 grid gap-3 p-4 sm:grid-cols-[1fr_190px_auto_auto] sm:items-end" method="GET">
        <div class="field"><label for="buscar">Buscar cliente o teléfono</label><input class="filter-input" id="buscar" name="buscar" value="{{ request('buscar') }}" placeholder="Nombre o número"></div>
        <div class="field"><label for="estado">Estado</label><select class="filter-input" name="estado" id="estado"><option value="">Todos</option>@foreach (\App\Models\Cita::ESTADOS as $estado)<option value="{{ $estado }}" @selected(request('estado') === $estado)>{{ ucfirst($estado) }}</option>@endforeach</select></div>
        <label class="flex min-h-[46px] items-center gap-2 px-2 text-sm font-bold text-stone-600"><input type="checkbox" name="hoy" value="1" @checked(request()->boolean('hoy'))> Solo hoy</label>
        <button class="button" type="submit">Filtrar</button>
    </form>
    <section class="surface table-wrap mt-5">
        <table>
            <thead><tr><th>Fecha y hora</th><th>Cliente</th><th>Servicio</th><th>Contacto</th><th>Estado</th><th></th></tr></thead>
            <tbody>
                @forelse ($citas as $cita)
                    <tr><td>{{ $cita->inicio->translatedFormat('d M Y · H:i') }}</td><td class="font-extrabold">{{ $cita->cliente }}</td><td>{{ $cita->servicio_nombre }}</td><td>{{ $cita->telefono }}</td><td><span class="status">{{ $cita->estado }}</span></td><td><a class="font-bold text-rose-700" href="{{ route('citas.show', $cita) }}">Ver</a></td></tr>
                @empty
                    <tr><td colspan="6" class="py-12 text-center text-stone-500">No encontramos citas para estos filtros.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
    <div class="mt-5">{{ $citas->links() }}</div>
@endsection
