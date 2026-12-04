<h1>¡Tu cita está confirmada!</h1>
<p>Hola {{ $cita->cliente }}, Chiqui Nails confirmó tu cita.</p>
<p><strong>Servicio:</strong> {{ $cita->servicio_nombre }}</p>
<p><strong>Fecha y hora:</strong> {{ $cita->inicio->translatedFormat('l j \d\e F \d\e Y, H:i') }}</p>
<p>¡Te esperamos!</p>
