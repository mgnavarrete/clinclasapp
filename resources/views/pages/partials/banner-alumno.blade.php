{{--
    Banner de la tarjeta de un alumno: un tema de color + patrón + ícono que
    siempre es el mismo para ese alumno, y avisos útiles (sesión hoy,
    cumpleaños cerca, pago atrasado).
    Uso: @include('pages.partials.banner-alumno', ['paciente' => $p, 'sesion' => $sesion, 'atrasado' => false])
--}}
@php
    $temas = [
        ['clase' => 'mar',    'icono' => 'ri-book-open-line'],
        ['clase' => 'sol',    'icono' => 'ri-lightbulb-flash-line'],
        ['clase' => 'coral',  'icono' => 'ri-palette-line'],
        ['clase' => 'salvia', 'icono' => 'ri-plant-line'],
        ['clase' => 'lila',   'icono' => 'ri-puzzle-2-line'],
        ['clase' => 'cielo',  'icono' => 'ri-rocket-2-line'],
    ];
    $tema = $temas[$paciente->id_paciente % count($temas)];

    $hoy = \Carbon\Carbon::today('America/Santiago');
    $diaHoy = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'][$hoy->dayOfWeek];

    $avisos = [];
    if (!empty($sesion) && $sesion->dia_semana === $diaHoy) {
        $avisos[] = ['ri-time-line', 'Hoy ' . \Carbon\Carbon::parse($sesion->hora_inicio)->format('H:i'), 'hoy'];
    }
    if ($paciente->fecha_nacimiento) {
        $nac = \Carbon\Carbon::parse($paciente->fecha_nacimiento);
        $cumple = $nac->copy()->year($hoy->year);
        if ($cumple->lt($hoy)) $cumple->addYear();
        $faltan = $hoy->diffInDays($cumple);
        if ($faltan <= 14) {
            $avisos[] = ['ri-cake-2-line', $faltan === 0 ? '¡Cumple hoy!' : ($faltan === 1 ? 'Cumple mañana' : "Cumple en {$faltan} días"), 'cumple'];
        }
    }
    if (!empty($atrasado)) {
        $avisos[] = ['ri-error-warning-line', 'Pago atrasado', 'atraso'];
    }
@endphp
<div class="card-img-top cc-banner cc-banner-{{ $tema['clase'] }}">
    <i class="{{ $tema['icono'] }} cc-banner-icono" aria-hidden="true"></i>
    @if ($avisos)
        <div class="cc-banner-avisos">
            @foreach ($avisos as [$icono, $texto, $tipo])
                <span class="cc-aviso cc-aviso-{{ $tipo }}"><i class="{{ $icono }}" aria-hidden="true"></i>{{ $texto }}</span>
            @endforeach
        </div>
    @endif
</div>
