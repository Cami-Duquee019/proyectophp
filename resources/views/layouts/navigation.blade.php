<nav class="flex flex-wrap items-center gap-1" aria-label="Navegación principal">
    @auth
        <a class="nav-link" href="{{ route('dashboard') }}">Inicio</a>
        <a class="nav-link" href="{{ route('citas.index') }}">Citas</a>
        <a class="nav-link" href="{{ route('citas.calendario') }}">Calendario</a>
        @can('manageUsers', \App\Models\User::class)
            <a class="nav-link" href="{{ route('admin.users.index') }}">Personal</a>
        @endcan
        <a class="nav-link" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link" type="submit">Salir</button></form>
    @else
        <a class="nav-link" href="{{ route('login') }}">Iniciar sesión</a>
        <a class="button" href="{{ route('citas.create') }}">Agendar cita</a>
    @endauth
</nav>
