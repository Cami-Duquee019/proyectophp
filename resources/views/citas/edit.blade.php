@extends('layouts.app')
@section('title', 'Editar cita')
@section('content')
    <div class="mx-auto max-w-3xl">
        <p class="eyebrow">Administración de cita</p><h1 class="mt-2 text-3xl font-black">Editar cita</h1>
        <form class="surface mt-6 p-5 sm:p-8" method="POST" action="{{ route('citas.update', $cita) }}">@include('citas._form')</form>
    </div>
@endsection
