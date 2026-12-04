@extends('layouts.guest')
@section('title', 'Recuperar contraseña')
@section('content')
    <p class="eyebrow">Recupera el acceso</p><h1 class="mt-2 text-3xl font-black">¿Olvidaste tu contraseña?</h1><p class="mt-3 text-stone-500">Escribe tu correo y te enviaremos un enlace para crear una nueva contraseña.</p>
    @if (session('status'))<div class="flash mt-4">{{ session('status') }}</div>@endif
    <form class="mt-6 space-y-4" method="POST" action="{{ route('password.email') }}">@csrf
        <div class="field"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>@error('email')<span class="field-error">{{ $message }}</span>@enderror</div>
        <button class="button w-full" type="submit">Enviar enlace de recuperación</button>
    </form>
@endsection
