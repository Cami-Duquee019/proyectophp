@extends('layouts.app')
@section('title', 'Mi perfil')
@section('content')
    <div class="mx-auto max-w-2xl"><p class="eyebrow">Tu cuenta</p><h1 class="mt-2 text-3xl font-black">Mi perfil</h1><p class="mt-2 text-stone-500">Mantén tus datos de contacto actualizados.</p>
        <form class="surface mt-6 space-y-5 p-5 sm:p-8" method="POST" action="{{ route('profile.update') }}">@csrf @method('PATCH')
            <div class="field"><label for="name">Nombre</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required>@error('name')<span class="field-error">{{ $message }}</span>@enderror</div>
            <div class="field"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>@error('email')<span class="field-error">{{ $message }}</span>@enderror</div>
            <div class="field"><label for="phone">Teléfono</label><input id="phone" name="phone" value="{{ old('phone', $user->phone) }}">@error('phone')<span class="field-error">{{ $message }}</span>@enderror</div>
            <p class="text-sm text-stone-500">Tipo de cuenta: <span class="font-bold capitalize">{{ $user->role }}</span></p>
            <button class="button" type="submit">Guardar perfil</button>
        </form>
    </div>
@endsection
