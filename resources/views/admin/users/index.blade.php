@extends('layouts.app')
@section('title', 'Personal')
@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4"><div><p class="eyebrow">Equipo y cuentas</p><h1 class="mt-2 text-3xl font-black">Usuarios</h1><p class="mt-2 text-stone-500">Administra el personal y las cuentas de clientes.</p></div><a class="button" href="{{ route('admin.users.create') }}">+ Nuevo usuario</a></div>
    <section class="surface table-wrap mt-6"><table><thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Rol</th><th></th></tr></thead><tbody>
        @forelse ($users as $user)
            <tr><td class="font-extrabold">{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->phone ?: '—' }}</td><td><span class="status">{{ $user->role }}</span></td><td class="flex items-center gap-3"><a class="font-bold text-rose-700" href="{{ route('admin.users.edit', $user) }}">Editar</a><form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('¿Eliminar esta cuenta?')">@csrf @method('DELETE')<button class="font-bold text-red-700" type="submit">Eliminar</button></form></td></tr>
        @empty
            <tr><td colspan="5" class="py-10 text-center text-stone-500">No hay usuarios registrados.</td></tr>
        @endforelse
    </tbody></table></section>
    <div class="mt-5">{{ $users->links() }}</div>
@endsection
