@extends('layouts.guest')
@section('title', 'Iniciar sesión')
@section('content')
    <p class="eyebrow">Qué gusto verte</p><h1 class="mt-2 text-3xl font-black">Inicia sesión</h1><p class="mt-2 text-stone-500">Accede a tus citas y a tu espacio personal.</p>
    @if (session('status'))<div class="flash mt-4">{{ session('status') }}</div>@endif
    <form class="mt-6 space-y-4" method="POST" action="{{ route('login') }}">
        @csrf
        <div class="field"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>@error('email')<span class="field-error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="password">Contraseña</label><input id="password" name="password" type="password" autocomplete="current-password" required>@error('password')<span class="field-error">{{ $message }}</span>@enderror</div>
        <label class="flex items-center gap-2 text-sm text-stone-600"><input type="checkbox" name="remember"> Recordarme</label>
        <button class="button w-full" type="submit">Entrar a mi cuenta</button>
    </form>
    <div class="mt-5 flex flex-wrap justify-between gap-2 text-sm"><a class="font-bold text-rose-700" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a><a class="font-bold text-rose-700" href="{{ route('register') }}">Crear cuenta</a></div>
@endsection
