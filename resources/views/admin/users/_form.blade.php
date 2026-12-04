@csrf
@if (isset($user)) @method('PUT') @endif
<div class="grid gap-4 sm:grid-cols-2">
    <div class="field"><label for="name">Nombre</label><input id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required>@error('name')<span class="field-error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="email">Correo</label><input id="email" name="email" type="email" value="{{ old('email', $user->email ?? '') }}" required>@error('email')<span class="field-error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="phone">Teléfono</label><input id="phone" name="phone" value="{{ old('phone', $user->phone ?? '') }}"></div>
    <div class="field"><label for="role">Rol</label><select id="role" name="role" required>@foreach (['admin' => 'Administradora', 'recepcion' => 'Recepción', 'cliente' => 'Cliente'] as $role => $label)<option value="{{ $role }}" @selected(old('role', $user->role ?? 'cliente') === $role)>{{ $label }}</option>@endforeach</select></div>
    <div class="field"><label for="password">{{ isset($user) ? 'Nueva contraseña (opcional)' : 'Contraseña' }}</label><input id="password" name="password" type="password" {{ isset($user) ? '' : 'required' }} autocomplete="new-password">@error('password')<span class="field-error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="password_confirmation">Confirmar contraseña</label><input id="password_confirmation" name="password_confirmation" type="password" {{ isset($user) ? '' : 'required' }} autocomplete="new-password"></div>
</div>
<div class="mt-6 flex gap-3"><button class="button" type="submit">Guardar usuario</button><a class="button secondary" href="{{ route('admin.users.index') }}">Cancelar</a></div>
