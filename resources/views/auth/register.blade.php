@extends('layouts.guest')
@section('title', 'Crear cuenta')
@section('content')
    <p class="eyebrow">Tu próxima cita empieza aquí</p><h1 class="mt-2 text-3xl font-black">Crea tu cuenta</h1><p class="mt-2 text-stone-500">Guarda tus datos y consulta tus reservas fácilmente.</p>
    <form class="mt-6 space-y-4" method="POST" action="{{ route('register') }}">
        @csrf
        <div class="field"><label for="name">Nombre completo</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>@error('name')<span class="field-error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<span class="field-error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="phone">Teléfono / WhatsApp</label><input id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel">@error('phone')<span class="field-error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password">Contraseña</label><input id="password" name="password" type="password" autocomplete="new-password" required>@error('password')<span class="field-error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password_confirmation">Confirmar contraseña</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
        <button class="button w-full" type="submit">Crear cuenta</button>
    </form>
    <p class="mt-5 text-center text-sm text-stone-600">¿Ya tienes cuenta? <a class="font-bold text-rose-700" href="{{ route('login') }}">Inicia sesión</a></p>
@endsection
