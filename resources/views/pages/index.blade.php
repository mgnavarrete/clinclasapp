@extends('layouts.master')

@section('styles')
      
@endsection

@section('content')

@php
    \Carbon\Carbon::setLocale('es');
    

@endphp
<div class="container-fluid">

<!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        @php
            $ahora = \Carbon\Carbon::now('America/Santiago');
            $saludo = $ahora->hour < 12 ? 'Buenos días' : ($ahora->hour < 20 ? 'Buenas tardes' : 'Buenas noches');
            $nombreCorto = explode(' ', trim(Auth::user()->name ?? ''))[0];
        @endphp
        <div>
            <h1 class="page-title fw-semibold fs-18 mb-1">{{ $saludo }}, {{ $nombreCorto }} 👋</h1>
            <p class="text-muted mb-0">{{ ucfirst($ahora->locale('es')->translatedFormat('l j \d\e F')) }}</p>
        </div>
        <div class="ms-md-1 ms-0 mt-3 mt-md-0 d-flex gap-2">
            <a href="{{ route('calendario.index') }}" class="btn btn-light"><i class="bx bx-calendar me-1"></i>Calendario</a>
            <a href="{{ route('pacientes.form') }}" class="btn btn-primary"><i class="ti ti-user-plus me-1"></i>Nuevo alumno</a>
        </div>
    </div>
<!-- Page Header Close -->


    {{-- ======================= HOY ======================= --}}
    <div class="row">
        <div class="col-12">
            <div class="card custom-card cc-hoy">
                <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <div class="card-title mb-0">
                        Hoy
                        <span class="badge bg-primary-transparent ms-2">{{ $eventosHoy->count() }} {{ $eventosHoy->count() === 1 ? 'evento' : 'eventos' }}</span>
                    </div>
                    @if ($porMarcar->isNotEmpty())
                        <a href="#por-marcar" class="btn btn-sm btn-outline-warning" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="por-marcar">
                            <i class="ti ti-alert-circle me-1"></i>{{ $porMarcar->count() }} {{ $porMarcar->count() === 1 ? 'sesión pasada' : 'sesiones pasadas' }} sin marcar
                        </a>
                    @endif
                </div>
                <div class="card-body p-0">
                    @forelse ($eventosHoy as $evento)
                        @php
                            $inicio = \Carbon\Carbon::parse($evento['hora_inicio']);
                            $esAhora = now('America/Santiago')->format('H:i:s') >= $evento['hora_inicio'] && now('America/Santiago')->format('H:i:s') <= ($evento['hora_final'] ?: $evento['hora_inicio']);
                        @endphp
                        <div class="cc-evento d-flex flex-wrap align-items-center gap-3 px-3 px-md-4 py-3 {{ $esAhora ? 'cc-evento-ahora' : '' }}">
                            <div class="cc-hora text-center">
                                <div class="fw-bold fs-16">{{ $inicio->format('H:i') }}</div>
                                @if ($evento['hora_final'] && $evento['hora_final'] !== '00:00:00')
                                    <div class="text-muted fs-11">{{ \Carbon\Carbon::parse($evento['hora_final'])->format('H:i') }}</div>
                                @endif
                            </div>
                            <x-avatar :nombre="$evento['paciente']->nombre ?? ''" size="avatar-md" />
                            <div class="flex-fill" style="min-width: 10rem;">
                                <a href="{{ route('pacientes.show', $evento['paciente']->id_paciente) }}" class="fw-semibold fs-15 d-block">{{ $evento['paciente']->nombre }}</a>
                                <span class="text-muted fs-12">
                                    {{ $evento['tipo'] === 'sesion' ? 'Sesión' : 'Reunión' }}
                                    @if ($esAhora) · <span class="text-success fw-semibold">Ahora</span> @endif
                                    @if ($evento['notas']) · <i class="ti ti-note"></i> {{ \Illuminate\Support\Str::limit($evento['notas'], 40) }} @endif
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-2 ms-auto">
                                @include('pages.partials.acciones-rapidas', ['tipo' => $evento['tipo'], 'id' => $evento['id'], 'estado' => $evento['estado'], 'notas' => $evento['notas']])
                                <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#{{ $evento['modal'] }}" title="Agregar notas o ver detalle">
                                    <i class="ti ti-dots"></i>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="ti ti-mood-smile fs-2 d-block mb-2"></i>
                            No tienes sesiones ni reuniones agendadas para hoy.
                        </div>
                    @endforelse

                    @if ($porMarcar->isNotEmpty())
                        <div class="collapse border-top" id="por-marcar">
                            <div class="px-3 px-md-4 pt-3 pb-1">
                                <p class="fw-semibold mb-1">Sesiones pasadas sin marcar (últimos 30 días)</p>
                                <p class="text-muted fs-12 mb-0">Los pagos del mes se calculan con las sesiones marcadas como realizadas o "no avisó".</p>
                            </div>
                            @foreach ($porMarcar as $estado)
                                <div class="cc-evento d-flex flex-wrap align-items-center gap-3 px-3 px-md-4 py-2">
                                    <div class="cc-hora text-center">
                                        <div class="fw-bold">{{ ucfirst(\Carbon\Carbon::parse($estado->fecha)->locale('es')->translatedFormat('D j')) }}</div>
                                        <div class="text-muted fs-11">{{ \Carbon\Carbon::parse($estado->hora_inicio)->format('H:i') }}</div>
                                    </div>
                                    <div class="flex-fill" style="min-width: 10rem;">
                                        <a href="{{ route('pacientes.show', $estado->sesion->paciente->id_paciente) }}" class="fw-semibold">{{ $estado->sesion->paciente->nombre }}</a>
                                    </div>
                                    <div class="ms-auto">
                                        @include('pages.partials.acciones-rapidas', ['tipo' => 'sesion', 'id' => $estado->id_estado, 'estado' => $estado->estado, 'notas' => $estado->notas])
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row d-flex align-items-stretch">
        <!-- Total de Pacientes -->
        <div class="col-6 col-lg-3 d-flex cc-kpi">
            <div class="card custom-card flex-fill">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-sm-6 pe-sm-0">
                            <p class="mb-2">
                                <span class="fs-14">Total Alumnos</span>
                            </p>
                            <p class="mb-2 fs-12">
                                <span class="fs-20 fw-semibold lh-1 vertical-bottom mb-0">{{ $totalPacientes }}</span>
                                <span class="d-block fs-10 fw-semibold text-muted">Inscritos</span>
                            </p>
                            {{-- <a href="{{ route('pacientes.index') }}" class="fs-12 mb-0 text-secondary">Ver Alumnos<i class="ti ti-chevron-right ms-1"></i></a> --}}
                        </div>
                        <div class="col-12 col-sm-6">
                            <p class="badge bg-primary-transparent float-end d-inline-flex" title="Sesiones pendientes que quedan esta semana">
                                <i class="ti ti-calendar-event me-1"></i>{{ $sesionesPendientes }} esta semana
                            </p>
                            <p class="main-card-icon mb-0"><span class="avatar avatar-md avatar-rounded bg-primary">
                                <i class="ti ti-users fs-16"></i>
                            </span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Ganado Mes Actual -->
        <div class="col-6 col-lg-3 d-flex cc-kpi">
            <div class="card custom-card flex-fill">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-sm-6 pe-sm-0">
                            <p class="mb-2">
                            <span class="fs-14">Ingresos</span>
                            </p>
                            <p class="mb-2 fs-12">
                                <span class="fs-20 fw-semibold lh-1 vertical-bottom mb-0">${{ number_format($totalGanadoMesActual, 0, ',', '.') }}</span>
                                <span class="d-block fs-10 fw-semibold text-muted">Estimado este mes</span>
                            </p>
                            {{-- <a href="/" class="fs-12 mb-0 text-secondary">Ver Ingresos<i class="ti ti-chevron-right ms-1"></i></a> --}}
                        </div>
                        <div class="col-12 col-sm-6">
                            @php
                                $diferenciaPagos = $totalGanadoMesActual - $totalGanadoMesPasado;
                                $iconoPagos = $diferenciaPagos >= 0 ? 'ti-caret-up' : 'ti-caret-down';
                                $colorPagos = $diferenciaPagos >= 0 ? 'bg-success-transparent' : 'bg-danger-transparent';
                            @endphp
                            <p class="badge {{ $colorPagos }} float-end d-inline-flex" title="Diferencia con lo pagado el mes pasado">
                                <i class="ti {{ $iconoPagos }} me-1"></i>
                                ${{ number_format(abs($diferenciaPagos), 0, ',', '.') }}
                            </p>
                            <p class="main-card-icon mb-0"><span class="avatar avatar-md avatar-rounded bg-success">
                                <i class="ti ti-coin fs-16"></i>
                            </span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagos Pendientes -->
        <div class="col-6 col-lg-3 d-flex cc-kpi">
            <div class="card custom-card flex-fill">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-sm-6 pe-sm-0">
                            <p class="mb-2">
                                <span class="fs-14">No Pagados</span>
                            </p>
                            <p class="mb-2 fs-12">
                                <span class="fs-20 fw-semibold lh-1 vertical-bottom mb-0">{{ $pagosPendientes->count() }}</span>
                                <span class="d-block fs-10 fw-semibold text-muted">Pendientes y atrasados</span>
                            </p>
                            {{-- <a href="{{ route('pagos.index') }}" class="fs-12 mb-0 text-secondary">Ver Pendientes<i class="ti ti-chevron-right ms-1"></i></a> --}}
                        </div>
                        <div class="col-12 col-sm-6">
                            @php
                                $diferenciaPendientes = $pagosPendientes->sum(function ($pago) {
                                    return $pago->valor_total;
                                });
                                $iconoPendientes = $diferenciaPendientes <= 0 ? 'ti-check' : 'ti-alert-circle';
                                $colorPendientes = $diferenciaPendientes <= 0 ? 'bg-success-transparent' : 'bg-danger-transparent';
                            @endphp
                            <p class="badge {{ $colorPendientes }} float-end d-inline-flex" title="Monto total por cobrar">
                                <i class="ti {{ $iconoPendientes }} me-1"></i>${{ number_format($diferenciaPendientes, 0, ',', '.') }}
                            </p>
                            <p class="main-card-icon mb-0"><span class="avatar avatar-md avatar-rounded bg-warning">
                                <i class="ti ti-coin-off fs-16"></i> 
                            </span> </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Ganado Mes Pasado -->
        <div class="col-6 col-lg-3 d-flex cc-kpi">
            <div class="card custom-card flex-fill">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-sm-6 pe-sm-0">
                            <p class="mb-2">
                                <span class="fs-14">Pagado</span>
                            </p>
                            <p class="mb-2 fs-12">
                                <span class="fs-20 fw-semibold lh-1 vertical-bottom mb-0">${{ number_format($totalGanadoMesPasado, 0, ',', '.') }}</span>
                                <span class="d-block fs-10 fw-semibold text-muted">Mes Pasado</span>
                            </p>
                            {{-- <a href="{{ route('pagos.index') }}" class="fs-12 mb-0 text-secondary">Ver Pagos<i class="ti ti-chevron-right ms-1"></i></a> --}}
                        </div>
                        <div class="col-12 col-sm-6">
                            @php
                                $diferenciaPagos = $diferenciaIngresos;
                                $iconoPagos = $diferenciaPagos >= 0 ? 'ti-caret-up' : 'ti-caret-down';
                                $colorPagos = $diferenciaPagos >= 0 ? 'bg-success-transparent' : 'bg-danger-transparent';
                            @endphp
                            <p class="badge {{ $colorPagos }} float-end d-inline-flex" title="Diferencia con el mes anterior">
                                <i class="ti {{ $iconoPagos }} me-1"></i>
                                ${{ number_format(abs($diferenciaPagos), 0, ',', '.') }}
                            </p>
                            <p class="main-card-icon mb-0"><span class="avatar avatar-md avatar-rounded bg-secondary">
                                <i class="ti ti-wallet fs-16"></i>
                            </span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   

    {{-- =============== PRÓXIMOS DÍAS · COBROS · CUMPLEAÑOS =============== --}}
    <div class="row">
        <div class="col-lg-7">
            <div class="card custom-card flex-fill timeline-container">
                    <div class="card-header d-flex justify-content-between">
                        <p class="card-title fw-semibold fs-18 mb-0">Próximos 7 días</p>
                    </div>
                    <div class="card-body p-0" style="max-height: 640px; overflow-y: auto;">
                        @php
                            $horaActual = \Carbon\Carbon::now();

                            if (empty($proximasSesiones) && empty($proximasReuniones)) {
                                $eventos = collect([]);
                            } else {
                                // Combinar sesiones y reuniones
                                $sesionesArray = is_array($proximasSesiones) ? collect($proximasSesiones) : $proximasSesiones;
                                $reunionesArray = is_array($proximasReuniones) ? collect($proximasReuniones) : $proximasReuniones;
                                
                                // Crear colecciones separadas para cada tipo de evento
                                $sesionesEventos = $sesionesArray->map(function($sesion) {
                                    return [
                                        'id' => $sesion->id_estado,
                                        'tipo' => 'sesion',
                                        'modal' => 'editEstado',
                                        'fecha' => $sesion->fecha,
                                        'hora_inicio' => $sesion->hora_inicio,
                                        'estado' => $sesion->estado,
                                        'paciente' => isset($sesion->sesion) && isset($sesion->sesion->paciente) ? $sesion->sesion->paciente : null
                                    ];
                                });
                                
                                $reunionesEventos = $reunionesArray->map(function($reunion) {
                                    return [
                                        'id' => $reunion->id_reunion,
                                        'tipo' => 'reunion',
                                        'modal' => 'editReunion',
                                        'fecha' => $reunion->fecha,
                                        'hora_inicio' => $reunion->hora_inicio,
                                        'estado' => $reunion->estado,
                                        'paciente' => isset($reunion->paciente) ? $reunion->paciente : null
                                    ];
                                });
                                
                                // Combinar las colecciones usando concat en lugar de merge
                                $eventos = $sesionesEventos->concat($reunionesEventos)->sortBy(function($evento) {
                                    return \Carbon\Carbon::parse($evento['fecha'] . ' ' . $evento['hora_inicio']);
                                });
                                // Los de hoy ya aparecen en la tarjeta "Hoy"
                                $eventos = $eventos->reject(fn ($evento) => \Carbon\Carbon::parse($evento['fecha'])->isToday());

                                $eventoMasProximo = $eventos->firstWhere(function($evento) use ($horaActual) {
                                    return \Carbon\Carbon::parse($evento['fecha'])->isToday() && \Carbon\Carbon::parse($evento['hora_inicio'])->greaterThanOrEqualTo($horaActual);
                                });

                                if (!$eventoMasProximo) {
                                    $eventoMasProximo = $eventos->firstWhere(function($evento) {
                                        return \Carbon\Carbon::parse($evento['fecha'])->isTomorrow();
                                    });
                                }
                            }
                        @endphp

                        <ul class="timeline list-unstyled mb-5">
                            @if($eventos->isEmpty())
                                <li>
                                    <div class="text-center">
                                        <div class="alert alert-warning text-center mb-3 ms-3 me-3" role="alert">
                                            No hay eventos agendados para los próximos días
                                        </div>
                                    </div>
                                </li>
                            @else
                                @foreach($eventos as $evento)
                                    <li>
                                        <div class="timeline-time text-end">
                                            <span class="date">
                                                @php
                                                    $fechaEvento = \Carbon\Carbon::parse($evento['fecha']);
                                                @endphp
                                                {{ $fechaEvento->isToday() ? 'Hoy' : ($fechaEvento->isTomorrow() ? 'Mañana' : ucfirst($fechaEvento->translatedFormat('D j'))) }}
                                            </span>
                                            <span class="time d-inline-block">{{ \Carbon\Carbon::parse($evento['hora_inicio'])->format('H:i') }}</span>
                                        </div>
                                        <div class="timeline-icon"></div>
                                        <div class="timeline-body {{ isset($eventoMasProximo) && $evento['id'] === $eventoMasProximo['id'] && $evento['tipo'] === $eventoMasProximo['tipo'] ? 'bg-outline-success' : 'bg-outline-primary' }}">
                                            <a href="javascript:void(0);" data-bs-target="#{{ $evento['modal'] }}{{ $evento['id'] }}" data-bs-toggle="modal">
                                                <div class="d-flex align-items-top timeline-main-content flex-wrap mt-0">
                                                    <x-avatar :nombre="$evento['paciente']->nombre ?? ''" size="avatar-md" class="me-3 mt-sm-0 mt-4" />
                                                    <div class="flex-fill">
                                                        <div class="d-flex align-items-center">
                                                            <div class="mt-sm-0 mt-2">
                                                                <p class="mb-0 fs-14 fw-semibold">{{ $evento['paciente']->nombre }}</p>
                                                                <p class="mb-0 text-muted">{{ ucfirst($evento['tipo']) }}</p>
                                                            </div>
                                                            <div class="ms-auto">
                                                                @php
                                                                    $colorEstado = match(strtolower($evento['estado'])) {
                                                                        'pendiente' => 'bg-warning',
                                                                        'cancelada' => 'bg-danger',
                                                                        'realizada' => 'bg-success',
                                                                        'realizada-sin-costo' => 'bg-success',
                                                                        default => 'bg-light text-muted'
                                                                    };
                                                                    $estadoLabel = strtolower($evento['estado']) === 'realizada-sin-costo'
                                                                        ? 'Realizada (sin costo)'
                                                                        : ucfirst($evento['estado']);
                                                                @endphp
                                                                <span class="float-end badge {{ $colorEstado }} timeline-badge mt-0 mt-sm-0">
                                                                    {{ $estadoLabel }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                </div>
        </div>
        <div class="col-lg-5">
            {{-- Por cobrar --}}
            <div class="card custom-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <p class="card-title fw-semibold fs-18 mb-0">Por cobrar</p>
                    <a href="{{ route('pagos.index') }}" class="fs-12">Ver pagos <i class="ti ti-chevron-right"></i></a>
                </div>
                <div class="card-body p-0" style="max-height: 340px; overflow-y: auto;">
                    @forelse ($pagosPendientes->sortBy(fn ($p) => [$p->estado === 'atrasado' ? 0 : 1, $p->mes]) as $pago)
                        <a href="{{ route('pagos.show', $pago->id_pago) }}" class="d-flex align-items-center gap-3 px-3 py-2 border-bottom text-reset cc-fila">
                            <x-avatar :nombre="$pago->paciente->nombre" size="avatar-sm" />
                            <div class="flex-fill">
                                <div class="fw-semibold">{{ $pago->paciente->nombre }}</div>
                                <div class="text-muted fs-12">{{ ucfirst(\Carbon\Carbon::parse($pago->mes)->locale('es')->translatedFormat('F Y')) }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">${{ number_format($pago->valor_total, 0, ',', '.') }}</div>
                                <span class="badge {{ $pago->estado === 'atrasado' ? 'bg-danger-transparent' : 'bg-warning-transparent' }}">{{ ucfirst($pago->estado) }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="ti ti-circle-check fs-2 d-block mb-2 text-success"></i>
                            Todo al día: no hay pagos pendientes.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Cumpleaños --}}
            <div class="card custom-card">
                <div class="card-header">
                    <p class="card-title fw-semibold fs-18 mb-0">Cumpleaños próximos</p>
                </div>
                <div class="card-body p-0">
                    @forelse ($cumpleanos as $c)
                        <a href="{{ route('pacientes.show', $c['paciente']->id_paciente) }}" class="d-flex align-items-center gap-3 px-3 py-2 border-bottom text-reset cc-fila">
                            <span class="fs-4" aria-hidden="true">🎂</span>
                            <div class="flex-fill">
                                <div class="fw-semibold">{{ $c['paciente']->nombre }}</div>
                                <div class="text-muted fs-12">Cumple {{ $c['edad'] }} años</div>
                            </div>
                            <span class="badge {{ $c['fecha']->isToday() ? 'bg-warning' : 'bg-light text-dark' }}">
                                {{ $c['fecha']->isToday() ? '¡Hoy!' : ($c['fecha']->isTomorrow() ? 'Mañana' : ucfirst($c['fecha']->locale('es')->translatedFormat('D j'))) }}
                            </span>
                        </a>
                    @empty
                        <div class="text-center text-muted py-4">Sin cumpleaños en los próximos 7 días.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- =============== INGRESOS =============== --}}
    <div class="row">
        <div class="col-12">
            <div class="card custom-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <p class="card-title fw-semibold fs-18 mb-0">Ingresos pagados · últimos 6 meses</p>
                    <a href="{{ route('dashboard.index') }}" class="fs-12">Ver métricas <i class="ti ti-chevron-right"></i></a>
                </div>
                <div class="card-body">
                    <div style="height: 260px;"><canvas id="graficoIngresos" aria-label="Ingresos pagados por mes" role="img"></canvas></div>
                </div>
            </div>
        </div>
    </div>

</div>
@include('pages.modals.editEstadoIdx')
@include('pages.modals.editReunionIdx')
@endsection

@section('scripts')
<script src="{{ asset('build/assets/libs/chart.js/chart.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var datos = @json($ingresosMensuales);
        var el = document.getElementById('graficoIngresos');
        if (!el || !window.Chart) return;
        new Chart(el, {
            type: 'bar',
            data: {
                labels: datos.map(function (d) { return d.mes; }),
                datasets: [{
                    data: datos.map(function (d) { return d.total; }),
                    backgroundColor: datos.map(function (d, i) { return i === datos.length - 1 ? '#3F8A9C' : '#1F4E6B'; }),
                    borderRadius: 8,
                    maxBarThickness: 48
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: function (c) { return '$' + c.parsed.y.toLocaleString('es-CL'); } } }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#ECE8E0' }, ticks: { callback: function (v) { return '$' + (v / 1000).toLocaleString('es-CL') + 'k'; } } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endsection
