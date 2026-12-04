@extends('layouts.app')
@section('title', 'Agendar cita')
@section('content')
    <div class="mx-auto max-w-3xl">
        <p class="eyebrow">Reserva tu momento</p><h1 class="mt-2 text-3xl font-black">Agenda una cita</h1>
        <p class="mt-2 mb-7 text-stone-500">Déjanos tus datos y el horario que prefieres. Te contactaremos para confirmar.</p>
        <form class="surface p-5 sm:p-8" method="POST" action="{{ route('citas.store') }}">@include('citas._form')</form>
    </div>
@endsection
