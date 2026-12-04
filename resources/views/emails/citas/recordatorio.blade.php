<h1>Recordatorio de tu cita</h1>
<p>Hola {{ $cita->cliente }}, te recordamos tu próxima cita en Chiqui Nails.</p>
<p><strong>Servicio:</strong> {{ $cita->servicio_nombre }}</p>
<p><strong>Fecha y hora:</strong> {{ $cita->inicio->translatedFormat('l j \d\e F \d\e Y, H:i') }}</p>
<p>¡Te esperamos!</p>
