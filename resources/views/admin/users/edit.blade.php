@extends('layouts.app')
@section('title', 'Editar usuario')
@section('content')
    <div class="mx-auto max-w-3xl"><p class="eyebrow">Equipo Chiqui Nails</p><h1 class="mt-2 text-3xl font-black">Editar usuario</h1><form class="surface mt-6 p-5 sm:p-8" method="POST" action="{{ route('admin.users.update', $user) }}">@include('admin.users._form')</form></div>
@endsection
