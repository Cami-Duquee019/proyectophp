@php
    $editing = isset($cita);
    $fecha = old('fecha', $editing ? $cita->inicio->format('Y-m-d') : now()->format('Y-m-d'));
    $hora = old('hora', $editing ? $cita->inicio->format('H:i') : '');
@endphp

@csrf
@if ($editing) @method('PUT') @endif
<div class="grid gap-5 sm:grid-cols-2">
    <div class="field sm:col-span-2"><label for="cliente">Nombre completo</label><input id="cliente" name="cliente" value="{{ old('cliente', $cita->cliente ?? auth()->user()?->name) }}" autocomplete="name" required>@error('cliente')<span class="field-error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="telefono">Teléfono / WhatsApp</label><input id="telefono" name="telefono" value="{{ old('telefono', $cita->telefono ?? auth()->user()?->phone) }}" autocomplete="tel" required>@error('telefono')<span class="field-error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="correo">Correo electrónico (opcional)</label><input id="correo" name="correo" type="email" value="{{ old('correo', $cita->correo ?? auth()->user()?->email) }}" autocomplete="email">@error('correo')<span class="field-error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="servicio">Servicio</label><select id="servicio" name="servicio" required><option value="">Elige tu servicio</option>@foreach (\App\Models\Cita::SERVICIOS as $key => $servicio)<option value="{{ $key }}" @selected(old('servicio', $cita->servicio ?? '') === $key)>{{ $servicio['nombre'] }} · {{ $servicio['minutos'] }} min · ${{ number_format($servicio['precio'], 0, ',', '.') }}</option>@endforeach</select>@error('servicio')<span class="field-error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="fecha">Fecha</label><input id="fecha" name="fecha" type="date" min="{{ now()->format('Y-m-d') }}" value="{{ $fecha }}" required>@error('fecha')<span class="field-error">{{ $message }}</span>@enderror</div>
    <div class="field"><label for="hora">Hora de inicio</label><input id="hora" name="hora" type="time" min="09:00" max="18:00" step="900" value="{{ $hora }}" required>@error('hora')<span class="field-error">{{ $message }}</span>@enderror</div>
    <div class="field sm:col-span-2"><label for="notas">Notas o diseño que tienes en mente (opcional)</label><textarea id="notas" name="notas" maxlength="1000">{{ old('notas', $cita->notas ?? '') }}</textarea>@error('notas')<span class="field-error">{{ $message }}</span>@enderror</div>
    @if ($editing && auth()->user()->isStaff())
        <div class="field"><label for="estado">Estado</label><select id="estado" name="estado">@foreach (\App\Models\Cita::ESTADOS as $estado)<option value="{{ $estado }}" @selected(old('estado', $cita->estado) === $estado)>{{ ucfirst($estado) }}</option>@endforeach</select></div>
    @endif
</div>
<div class="mt-6 flex flex-wrap gap-3"><button class="button" type="submit">{{ $editing ? 'Guardar cambios' : 'Solicitar cita' }}</button><a class="button secondary" href="{{ $editing ? route('citas.show', $cita) : route('home') }}">Cancelar</a></div>
