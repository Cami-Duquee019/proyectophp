@extends('layouts.app')
@section('title', 'Nuevo usuario')
@section('content')
    <div class="mx-auto max-w-3xl"><p class="eyebrow">Equipo Chiqui Nails</p><h1 class="mt-2 text-3xl font-black">Crear usuario</h1><form class="surface mt-6 p-5 sm:p-8" method="POST" action="{{ route('admin.users.store') }}">@include('admin.users._form')</form></div>
@endsection
