@extends('layouts.guest')
@section('title', 'Nueva contraseña')
@section('content')
    <p class="eyebrow">Un último paso</p><h1 class="mt-2 text-3xl font-black">Crea una contraseña nueva</h1>
    <form class="mt-6 space-y-4" method="POST" action="{{ route('password.store') }}">@csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="field"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required>@error('email')<span class="field-error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password">Nueva contraseña</label><input id="password" name="password" type="password" required>@error('password')<span class="field-error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password_confirmation">Confirmar contraseña</label><input id="password_confirmation" name="password_confirmation" type="password" required></div>
        <button class="button w-full" type="submit">Guardar contraseña</button>
    </form>
@endsection
