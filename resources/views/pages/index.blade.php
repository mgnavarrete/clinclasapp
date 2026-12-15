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
   

    {{-- ======================= HOY ======================= --}}
    @php
        $ahoraHora = now('America/Santiago')->format('H:i:s');
        $marcados = $eventosHoy->where('estado', '!=', 'pendiente')->count();
        $enCurso = $eventosHoy->first(fn ($e) => $ahoraHora >= $e['hora_inicio'] && $ahoraHora <= ($e['hora_final'] ?: $e['hora_inicio']));
        $proximo = $enCurso ?? $eventosHoy->first(fn ($e) => $e['hora_inicio'] > $ahoraHora);
        $diaListo = $eventosHoy->isNotEmpty() && $marcados === $eventosHoy->count();
    @endphp
    <div class="row">
        <div class="col-12">
            <div class="card custom-card cc-hoy">
                <div class="card-body d-flex flex-wrap align-items-center gap-3">
                    <div class="cc-hoy-icono {{ $diaListo ? 'listo' : '' }}" aria-hidden="true">
                        <i class="{{ $diaListo ? 'ri-check-double-line' : 'ri-sun-line' }}"></i>
                    </div>
                    <div class="flex-fill" style="min-width: 12rem;">
                        @if ($eventosHoy->isEmpty())
                            <div class="fw-semibold fs-16">Hoy no tienes sesiones ni reuniones</div>
                            <div class="text-muted fs-13">Disfruta el día ✨</div>
                        @elseif ($diaListo)
                            <div class="fw-semibold fs-16">Día cerrado</div>
                            <div class="text-muted fs-13">Las {{ $eventosHoy->count() }} {{ $eventosHoy->count() === 1 ? 'actividad quedó marcada' : 'actividades quedaron marcadas' }}.</div>
                        @else
                            <div class="fw-semibold fs-16">
                                Hoy tienes {{ $eventosHoy->count() }} {{ $eventosHoy->count() === 1 ? 'actividad' : 'actividades' }}
                            </div>
                            <div class="text-muted fs-13">
                                @if ($proximo)
                                    {{ $enCurso ? 'Ahora' : 'Próxima' }}:
                                    <strong class="text-dark">{{ \Carbon\Carbon::parse($proximo['hora_inicio'])->format('H:i') }} · {{ $proximo['paciente']->nombre }}</strong>
                                    ·
                                @endif
                                {{ $marcados }} de {{ $eventosHoy->count() }} marcadas
                            </div>
                            <div class="progress cc-progreso mt-2" style="max-width: 18rem;" role="img" aria-label="{{ $marcados }} de {{ $eventosHoy->count() }} marcadas">
                                <div class="progress-bar" style="width: {{ $eventosHoy->count() ? round($marcados * 100 / $eventosHoy->count()) : 0 }}%; background: #2E9A78;"></div>
                            </div>
                        @endif
                        @if ($porMarcar->isNotEmpty())
                            <div class="fs-12 mt-2 text-warning-emphasis"><i class="ri-error-warning-line me-1"></i>{{ $porMarcar->count() }} {{ $porMarcar->count() === 1 ? 'sesión de días anteriores' : 'sesiones de días anteriores' }} sin marcar</div>
                        @endif
                    </div>
                    @if ($eventosHoy->isNotEmpty() || $porMarcar->isNotEmpty())
                        <button type="button" class="btn {{ $diaListo && $porMarcar->isEmpty() ? 'btn-light' : 'btn-primary' }} btn-lg cc-btn-revisar" data-bs-toggle="modal" data-bs-target="#revisarDia">
                            <i class="ri-list-check-3 me-1"></i>{{ $diaListo && $porMarcar->isEmpty() ? 'Ver día' : 'Revisar día' }}
                        </button>
                    @endif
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
{{-- Revisar / cerrar el día --}}
<div class="modal fade" id="revisarDia" tabindex="-1" aria-labelledby="revisarDiaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-fullscreen-sm-down">
        <form class="modal-content" method="POST" action="{{ route('dia.cerrar') }}">
            @csrf
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="revisarDiaTitulo">Revisar el día</h5>
                    <div class="text-muted fs-13">{{ ucfirst(now('America/Santiago')->locale('es')->translatedFormat('l j \d\e F')) }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-0">
                @php
                    $opciones = [
                        'sesion' => ['pendiente' => 'Pendiente', 'realizada' => 'Realizada', 'no avisó' => 'No avisó', 'cancelada' => 'Cancelada'],
                        'reunion' => ['pendiente' => 'Pendiente', 'realizada' => 'Realizada', 'realizada-sin-costo' => 'Sin costo', 'cancelada' => 'Cancelada'],
                    ];
                    $fila = function ($tipo, $id, $estado, $hora, $paciente, $etiqueta) use ($opciones) {
                        return compact('tipo', 'id', 'estado', 'hora', 'paciente', 'etiqueta') + ['opciones' => $opciones[$tipo]];
                    };
                    $filasHoy = $eventosHoy->map(fn ($e) => $fila($e['tipo'], $e['id'], $e['estado'], \Carbon\Carbon::parse($e['hora_inicio'])->format('H:i'), $e['paciente'], $e['tipo'] === 'sesion' ? 'Sesión' : 'Reunión'));
                    $filasAntes = $porMarcar->map(fn ($e) => $fila('sesion', $e->id_estado, $e->estado, ucfirst(\Carbon\Carbon::parse($e->fecha)->locale('es')->translatedFormat('D j')), $e->sesion->paciente, \Carbon\Carbon::parse($e->hora_inicio)->format('H:i')));
                @endphp

                @if ($filasHoy->isNotEmpty())
                    <div class="d-flex justify-content-between align-items-center px-3 px-md-4 pt-3 pb-2">
                        <span class="fw-semibold">Hoy</span>
                        <button type="button" class="btn btn-sm btn-success-light" data-marcar-todas="hoy"><i class="ri-check-double-line me-1"></i>Todas realizadas</button>
                    </div>
                    <div data-grupo="hoy">
                        @foreach ($filasHoy as $f) @include('pages.partials.fila-revisar-dia', $f) @endforeach
                    </div>
                @endif

                @if ($filasAntes->isNotEmpty())
                    <div class="border-top mt-2">
                        <a class="d-flex justify-content-between align-items-center px-3 px-md-4 py-3 text-reset" data-bs-toggle="collapse" href="#revisarAntes" role="button" aria-expanded="{{ $filasHoy->isEmpty() ? 'true' : 'false' }}" aria-controls="revisarAntes">
                            <span>
                                <span class="fw-semibold">Días anteriores sin marcar</span>
                                <span class="badge bg-warning ms-1">{{ $filasAntes->count() }}</span>
                                <span class="d-block text-muted fs-12">Los pagos del mes solo cuentan las sesiones marcadas.</span>
                            </span>
                            <i class="ri-arrow-down-s-line fs-20"></i>
                        </a>
                        <div class="collapse {{ $filasHoy->isEmpty() ? 'show' : '' }}" id="revisarAntes">
                            <div class="text-end px-3 px-md-4 pb-2">
                                <button type="button" class="btn btn-sm btn-success-light" data-marcar-todas="antes"><i class="ri-check-double-line me-1"></i>Todas realizadas</button>
                            </div>
                            <div data-grupo="antes">
                                @foreach ($filasAntes as $f) @include('pages.partials.fila-revisar-dia', $f) @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            <div class="modal-footer justify-content-between">
                <span class="text-muted fs-13" id="revisarDiaCambios">Sin cambios</span>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="revisarDiaGuardar" disabled><i class="ri-save-line me-1"></i>Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Revisar día: cuenta cambios y solo envía las filas modificadas
    (function () {
        var modal = document.getElementById('revisarDia');
        if (!modal) return;
        var form = modal.querySelector('form');
        function contar() {
            var n = 0;
            form.querySelectorAll('[data-fila]').forEach(function (fila) {
                var sel = fila.querySelector('input:checked');
                var cambio = sel && sel.value !== fila.dataset.original;
                fila.classList.toggle('cc-cambiada', !!cambio);
                if (cambio) n++;
            });
            document.getElementById('revisarDiaCambios').textContent = n === 0 ? 'Sin cambios' : (n === 1 ? '1 cambio' : n + ' cambios');
            document.getElementById('revisarDiaGuardar').disabled = n === 0;
        }
        form.addEventListener('change', contar);
        form.querySelectorAll('[data-marcar-todas]').forEach(function (b) {
            b.addEventListener('click', function () {
                form.querySelectorAll('[data-grupo="' + b.dataset.marcarTodas + '"] [data-fila]').forEach(function (fila) {
                    var r = fila.querySelector('input[value="realizada"]');
                    if (r && fila.dataset.original === 'pendiente') r.checked = true;
                });
                contar();
            });
        });
        form.addEventListener('submit', function () {
            // Las filas sin cambios no se envían
            form.querySelectorAll('[data-fila]').forEach(function (fila) {
                var sel = fila.querySelector('input:checked');
                if (!sel || sel.value === fila.dataset.original) fila.querySelectorAll('input').forEach(function (i) { i.disabled = true; });
            });
        });
    })();
</script>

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
