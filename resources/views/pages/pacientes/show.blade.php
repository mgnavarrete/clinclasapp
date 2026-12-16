@extends('layouts.master')

@section('styles')
<!-- DATE & TIME PICKER JS -->
<script src="{{asset('build/assets/libs/flatpickr/flatpickr.min.js')}}"></script>
<script src="path/to/flatpickr/l10n/es.js"></script>
<link rel="stylesheet" href="{{asset('build/assets/libs/glightbox/css/glightbox.min.css')}}">       
@vite('resources/assets/js/date&time_pickers.js')
    
@endsection

@section('content')
@php
    \Carbon\Carbon::setLocale('es');

@endphp
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Perfil de {{ $paciente->nombre }}</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('index') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Perfil</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header Close -->
  
    <!-- Start::row-1 -->
    <div class="row">
        <div class="col-md-5 d-flex">
            <div class="card custom-card overflow-hidden">
                <div class="card-body p-0">
                    <div class="d-sm-flex align-items-top p-4 border-bottom-0 main-profile-cover">
                        <div>
                            <x-avatar :nombre="$paciente->nombre" size="avatar-xxl" class="me-3 fs-24" />

                            
                        </div>
                        <div class="flex-fill main-profile-info">
                    
                            <div class="d-flex flex-wrap align-item-center  justify-content-between mt-3">
                                <h6 class="fw-semibold  mb-3 text-fixed-white">{{ $paciente->nombre }} <span class="text-muted fs-14"></span></h6>
                                    <button class="btn btn-sm btn-icon btn-wave waves-effect waves-light fs-10 border-0 p-0" type="button" data-bs-toggle="modal" data-bs-target="#editPaciente">
                                        <i class="ri-pencil-line text-white"></i>
                                    </button>
                            </div>
                                
                                
       
                            <p class="fs-14 text-fixed-white mb-2 op-6">  
                                <span class="me-2"><i class="bx bx-id-card me-1 align-middle"></i> {{ $paciente->rut }}</span> 
                                <span><i class="ri-cake-2-line me-1 align-middle"></i> {{ \Carbon\Carbon::parse($paciente->fecha_nacimiento)->format('d-m-Y') }}</span> 
                            </p>
                            <p class="fs-14 text-fixed-white mb-2 op-6">  
                                <span class="me-2"><i class=" ri-home-heart-line me-1 align-middle"></i>{{ $paciente->direccion }}</span> 
                        
                            </p>
                            <p class="fs-14 text-fixed-white mb-2 op-6">  
                                <span class="me-2"><i class=" ri-git-repository-line me-1 align-middle"></i>{{ $paciente->curso }}</span> 
                                <span><i class="ri-building-line me-1 align-middle"></i>{{ $paciente->colegio }}</span> 
                            </p>
                            
                        </div>
                    </div>
                    @php
                        $conteo = [
                            'realizada' => $estadoSesiones->whereIn('estado', \App\Models\EstadoSesion::HECHAS)->count(),
                            'no avisó' => $estadoSesiones->where('estado', 'no avisó')->count(),
                            'cancelada' => $estadoSesiones->where('estado', 'cancelada')->count(),
                            'pendiente' => $estadoSesiones->where('estado', 'pendiente')->count(),
                        ];
                        $totalAnio = array_sum($conteo);
                        $pct = fn ($n) => $totalAnio ? round($n * 100 / $totalAnio, 1) : 0;
                    @endphp
                    @if ($totalAnio > 0)
                        <div class="px-4 pt-4 pb-3 border-bottom border-block-end-dashed">
                            <div class="d-flex justify-content-between align-items-baseline mb-2">
                                <p class="fs-15 mb-0 fw-semibold">Año {{ $currentYear }}</p>
                                <span class="text-muted fs-12">{{ $conteo['realizada'] }} de {{ $totalAnio }} sesiones realizadas</span>
                            </div>
                            <div class="progress cc-progreso" role="img" aria-label="Realizadas {{ $conteo['realizada'] }}, no avisó {{ $conteo['no avisó'] }}, canceladas {{ $conteo['cancelada'] }}, pendientes {{ $conteo['pendiente'] }}">
                                <div class="progress-bar" style="width: {{ $pct($conteo['realizada']) }}%; background: #2E9A78;"></div>
                                <div class="progress-bar" style="width: {{ $pct($conteo['no avisó']) }}%; background: #9C6B98;"></div>
                                <div class="progress-bar" style="width: {{ $pct($conteo['cancelada']) }}%; background: #D9675B;"></div>
                                <div class="progress-bar" style="width: {{ $pct($conteo['pendiente']) }}%; background: #CFE3E8;"></div>
                            </div>
                            <div class="cc-leyenda mt-2">
                                <span style="--c:#2E9A78">{{ $conteo['realizada'] }} realizadas</span>
                                <span style="--c:#9C6B98">{{ $conteo['no avisó'] }} no avisó</span>
                                <span style="--c:#D9675B">{{ $conteo['cancelada'] }} canceladas</span>
                                <span style="--c:#CFE3E8">{{ $conteo['pendiente'] }} pendientes</span>
                            </div>
                        </div>
                    @endif
                    <div class="p-4 border-bottom border-block-end-dashed">
                        <div class="mb-4">
                            <div class="d-flex flex-wrap align-item-center  justify-content-between">
                                <p class="fs-15 mb-2 me-4 fw-semibold">Información Adicional:</p>
                            </div>
                            <p class="fs-12 text-muted op-7 mb-0">
                                {{ $paciente->info_adicional }}
                            </p>
                        </div>   
                    </div>  

                    <div class="p-4 border-bottom border-block-end-dashed">
                        <div class="d-flex flex-wrap align-item-center  justify-content-between">
                            <p class="fs-15 mb-2 me-4 fw-semibold">Información Sesiones:</p>
                            <button class="btn btn-sm btn-icon btn-wave waves-effect waves-light fs-10 border-0 p-0" type="button" data-bs-toggle="modal" data-bs-target="#editSesion">
                                <i class="ri-pencil-line"></i>
                            </button>
                        </div>
                        
                        <div class="text-muted">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <small class="text-muted">
                                    Mostrando sesiones activas del año {{ $currentYear }}.
                                </small>
                                @if($sesionesHistoricas->count() > 0 || $estadoSesionesHistoricas->count() > 0)
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                        data-bs-toggle="modal" data-bs-target="#sesionesHistoricasModal">
                                        <i class="ri-history-line me-1"></i>Ver históricas
                                    </button>
                                @endif
                            </div>

                            @if($sesionesPaciente->count() > 0)
                                <div class="row">
                                    @php
                                        $sesionAnual = 0;
                                    @endphp
                                    @foreach ($sesionesPaciente as $sesion)
                                    @php
                                        $sesionAnual ++;
                                    @endphp
                                    <div class="d-flex flex-wrap align-item-center  justify-content-between">
                                        <p class="fs-15 mb-2 me-4 fw-semibold">Sesión {{ $sesionAnual }}:</p>
                            
                                    </div>
                                    
                                    <div class="col-md-6">
                                        @if ($sesion->dia_semana !== "no definido")
                                        <p class="mb-3">
                                            <span class="avatar avatar-sm avatar-rounded me-2 bg-light text-muted">
                                                <i class="ri-calendar-check-fill align-middle fs-14"></i>
                                            </span>
                                            {{ ucfirst($sesion->dia_semana) }}
                                        </p>
                                        @endif
                                        <p class="mb-3">
                                            <span class="avatar avatar-sm avatar-rounded me-2 bg-light text-muted">
                                                <i class="ri-palette-line align-middle fs-14"></i>
                                            </span>
                                            {{ ucfirst($sesion->tipo) }}
                                        </p>
                                    </div>
                                   
                                    <div class="col-md-6">
                                        @if ($sesion->dia_semana !== "no definido")
                                        <p class="mb-3">
                                            <span class="avatar avatar-sm avatar-rounded me-2 bg-light text-muted">
                                                <i class="ri-time-line align-middle fs-14"></i>
                                            </span>
                                            {{ date('H:i', strtotime($sesion->hora_inicio))}} a {{ date('H:i', strtotime($sesion->hora_final))}}
                                        </p>
                                        @endif
                                        <p class="mb-3">
                                            <span class="avatar avatar-sm avatar-rounded me-2 bg-light text-muted">
                                                <i class="bx bx-money align-middle fs-14"></i>
                                                </span>
                                            ${{ number_format($sesion->valor, 0, ',', '.') }}
                                        </p>  
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-warning d-flex align-items-center" role="alert">
                                    <span class="avatar avatar-sm avatar-rounded me-2 bg-warning-transparent">
                                        <i class="ri-alert-line align-middle fs-14"></i>
                                    </span>
                                    <div>
                                        <strong>No tiene sesiones activas en {{ $currentYear }}</strong>
                                        <p class="mb-0 fs-12">Puedes revisar sesiones de otros años en "Ver históricas".</p>
                                    </div>
                                </div>
                            @endif
                            
                        </div>
                    </div>

                    <div class="p-4 border-bottom border-block-end-dashed">
                        <div class="d-flex flex-wrap align-item-center  justify-content-between">
                            <p class="fs-15 mb-2 me-4 fw-semibold">Información Apoderados:</p>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-icon btn-wave waves-effect waves-light fs-10 border-0 p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ri-pencil-line"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#createTutor">Agregar</a></li>

                                </ul>
                            </div>
                        </div>
                        <div class="text-muted">
                            <div class="row">
                                @forelse ($apoderadosPaciente as $apoderado)
                                    @php
                                        $wa = \App\Support\Telefono::whatsapp($apoderado->telefono);
                                        $tel = \App\Support\Telefono::tel($apoderado->telefono);
                                    @endphp
                                    <div class="col-sm-6 col-lg-12 col-xxl-6 mb-3">
                                        <div class="cc-apoderado h-100">
                                            <div class="d-flex align-items-center gap-2 mb-1">
                                                <x-avatar :nombre="$apoderado->nombre" size="avatar-sm" />
                                                <div class="fw-semibold text-dark text-truncate">{{ $apoderado->nombre }}</div>
                                            </div>
                                            @if ($apoderado->telefono)
                                                <div class="fs-12 text-muted">{{ $apoderado->telefono }}</div>
                                            @endif
                                            @if ($apoderado->mail)
                                                <div class="fs-12 text-muted text-truncate" title="{{ $apoderado->mail }}">{{ $apoderado->mail }}</div>
                                            @endif
                                            <div class="d-flex flex-wrap gap-1 mt-2">
                                                @if ($wa)
                                                    <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-sm btn-success-light" title="Escribir por WhatsApp"><i class="ri-whatsapp-line me-1"></i>WhatsApp</a>
                                                    <a href="{{ $tel }}" class="btn btn-sm btn-light" title="Llamar" aria-label="Llamar a {{ $apoderado->nombre }}"><i class="ri-phone-line"></i></a>
                                                @endif
                                                @if ($apoderado->mail)
                                                    <a href="mailto:{{ $apoderado->mail }}" class="btn btn-sm btn-light" title="Enviar correo" aria-label="Enviar correo a {{ $apoderado->nombre }}"><i class="ri-mail-line"></i></a>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#editTutor"
                                                        data-accion="{{ route('tutores.update', $apoderado->id_tutor) }}"
                                                        data-nombre="{{ $apoderado->nombre }}" data-telefono="{{ $apoderado->telefono }}" data-mail="{{ $apoderado->mail }}"
                                                        title="Editar apoderado" aria-label="Editar a {{ $apoderado->nombre }}"><i class="ri-pencil-line"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 fs-13">No hay apoderados registrados.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <div class="p-4 border-block-end-dashed">
                        <div class="d-flex flex-wrap align-item-center  justify-content-between">
                            <p class="fs-15 mb-2 me-4 fw-semibold">Información Especialistas:</p>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-icon btn-wave waves-effect waves-light fs-10 border-0 p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ri-pencil-line"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#asignarEspecialista">Agregar Especialista Existente</a></li>
                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#createEspecialista">Agregar Nuevo Especialista</a></li>
                                    

                                </ul>
                            </div>
                        </div>
                        <div class="text-muted">
                            <div class="row">
                                
                                @if($especialistasPaciente->isEmpty())
                                <p class="mb-3">
                                    No tiene especialistas asignados.
                                </p>
                                @else
                                    @foreach ($especialistasPaciente as $especialista)
                                        <div class="col-md-6 mb-3 border-bottom border-block-end-dashed">
                                            <p class="mb-3">
                                                <span class="avatar avatar-sm avatar-rounded me-2 bg-light text-muted">
                                                    <i class="bx bx-user align-middle fs-14"></i>
                                                </span>
                                                {{ $especialista->nombre }}
                                            </p>

                                            <p class="mb-3">
                                                <span class="avatar avatar-sm avatar-rounded me-2 bg-light text-muted">
                                                    <i class="ri-mail-line align-middle fs-14"></i>
                                                </span>
                                                {{ $especialista->mail }}
                                            </p>
                                            <p class="mb-3">
                                                <span class="avatar avatar-sm avatar-rounded me-2 bg-light text-muted">
                                                    <i class="ri-phone-line align-middle fs-14"></i>
                                                </span>
                                                {{ $especialista->telefono }}
                                            </p>

                                            <p class="mb-3">
                                                <span class="avatar avatar-sm avatar-rounded me-2 bg-light text-muted">
                                                    <i class="ri-briefcase-line align-middle fs-14"></i>
                                                </span>
                                                {{ $especialista->especialidad }}
                                            </p>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7 d-flex">
            <div class="card custom-card" style="background-color: transparent;">
                <div class="card-body p-0">
                    <div class="p-3 border-bottom border-block-end-dashed d-flex align-items-center justify-content-between">
                        <div>
                            <ul class="nav nav-tabs mb-0 tab-style-6 justify-content-start" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="sesionesMes-tab" data-bs-toggle="tab"
                                        data-bs-target="#sesionesMes-tab-pane" type="button" role="tab"
                                        aria-controls="sesionesMes-tab-pane" aria-selected="true"><i
                                            class="ri-bill-line me-1 align-middle d-inline-block"></i>Sesiones de {{ ucfirst(\Carbon\Carbon::now()->translatedFormat('F')) }}</button>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="reuniones-tab" data-bs-toggle="tab"
                                        data-bs-target="#reuniones-tab-pane" type="button" role="tab"
                                        aria-controls="reuniones-tab-pane" aria-selected="false"><i
                                            class="ri-briefcase-4-line me-1 align-middle d-inline-block"></i>Reuniones</button>
                                </li>


                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pagos-tab" data-bs-toggle="tab"
                                        data-bs-target="#pagos-tab-pane" type="button" role="tab"
                                        aria-controls="pagos-tab-pane" aria-selected="false"><i
                                            class="ri-money-dollar-box-line me-1 align-middle d-inline-block"></i>Pagos</button>
                                </li>
                                



                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="sesionesPasadas-tab" data-bs-toggle="tab"
                                        data-bs-target="#sesionesPasadas-tab-pane" type="button" role="tab"
                                        aria-controls="sesionesPasadas-tab-pane" aria-selected="false"><i
                                            class="ri-attachment-line me-1 align-middle d-inline-block"></i>Resto del Año {{ $currentYear }}</button>
                                </li>

                            </ul>
                        </div>   
                        <div class="d-flex align-items-center">
                            @if($sesionesHistoricas->count() > 0 || $estadoSesionesHistoricas->count() > 0)
                                <button class="btn btn-outline-secondary btn-wave waves-effect waves-light px-3 me-2" type="button" data-bs-toggle="modal" data-bs-target="#sesionesHistoricasModal">
                                    <i class="ri-history-line me-1"></i>Históricas
                                </button>
                            @endif
                            <div class="dropdown">
                                <button class="btn btn-primary btn-wave waves-effect waves-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ti ti-plus me-1"></i>Agendar
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#agendarReunion">Agendar Reunión</a></li>
                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#agendarSesion">Agendar Sesión</a></li>
                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#agendarSesionAnual">Generar Sesiones Anuales</a></li>
        
                                </ul>
                            </div>
                        </div> 
                    </div>
                    <div class="p-3">
                        <div class="tab-content h-100 w-100" id="myTabContent">
                            <div class="tab-pane show active fade p-0 border-0 h-100" id="sesionesMes-tab-pane"
                                role="tabpanel" aria-labelledby="sesionesMes-tab" tabindex="0">
                                @php
                                    $sesionesMesActual = $estadoSesiones->filter(function($estado) {
                                        return \Carbon\Carbon::parse($estado->fecha)->isCurrentMonth();
                                    });
                                @endphp
                                <div class="cc-lista-sesiones">
                                    @forelse ($sesionesMesActual as $estado)
                                        @php
                                            $fecha = \Carbon\Carbon::parse($estado->fecha);
                                            $badge = match ($estado->estado) {
                                                'realizada', 'realizada-pagada', 'realizada-sin-costo' => 'bg-success', 'cancelada' => 'bg-danger', 'no avisó' => 'bg-secondary', default => 'bg-warning',
                                            };
                                        @endphp
                                        <div class="cc-evento d-flex flex-wrap align-items-center gap-3 py-3 {{ $fecha->isToday() ? 'cc-evento-ahora' : '' }}">
                                            <div class="cc-hora text-center">
                                                <div class="fw-bold">{{ ucfirst($fecha->locale('es')->translatedFormat('D j')) }}</div>
                                                <div class="text-muted fs-11">{{ \Carbon\Carbon::parse($estado->hora_inicio)->format('H:i') }}–{{ \Carbon\Carbon::parse($estado->hora_final)->format('H:i') }}</div>
                                            </div>
                                            <div class="flex-fill" style="min-width: 9rem;">
                                                <span class="badge {{ $badge }}">{{ \App\Models\EstadoSesion::etiqueta($estado->estado) }}</span>
                                                <div class="fs-12 text-muted mt-1">{{ $estado->notas ?: 'Sin notas' }}</div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 ms-auto">
                                                @include('pages.partials.acciones-rapidas', ['tipo' => 'sesion', 'id' => $estado->id_estado, 'estado' => $estado->estado, 'notas' => $estado->notas, 'volver' => 'ficha'])
                                                <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#editEstado{{ $estado->id_estado }}" title="Notas y detalle"><i class="ti ti-dots"></i></button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="alert alert-info mb-0">
                                            <i class="ri-information-line me-1"></i>No hay sesiones registradas este mes.
                                        </div>
                                    @endforelse
                                </div>
                                
                            </div>
                            <div class="tab-pane fade p-0 border-0 h-100" id="reuniones-tab-pane"
                                role="tabpanel" aria-labelledby="reuniones-tab" tabindex="0">
                                <div class="row d-flex align-items-stretch">
                                    @foreach ($reuniones as $reunion)
                                    
                                    <div class="col-md-6 d-flex">
                                        @php
                                            $estadoReunionLabel = $reunion->estado === 'realizada-sin-costo'
                                                ? 'Realizada (sin costo)'
                                                : ucfirst($reunion->estado);
                                        @endphp
                                        <div class="card custom-card flex-fill
                                            @if($reunion->estado === 'realizada' || $reunion->estado === 'realizada-sin-costo') task-completed-card
                                            @elseif($reunion->estado === 'pendiente') task-pending-card
                                            @elseif($reunion->estado === 'cancelada') task-inprogress-card
                                            @endif"
                                            data-bs-toggle="modal" data-bs-target="#editReunion{{ $reunion->id_reunion }}">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between flex-wrap gap-2">
                                                    <div>
                                                        <p class="fw-semibold mb-3 d-flex align-items-center">
                                                            <a><i class="ri-briefcase-4-fill fs-16 op-5 me-1 text-muted"></i></a>
                                                            {{ ucfirst(\Carbon\Carbon::parse($reunion->fecha)->translatedFormat('l')) }} {{ \Carbon\Carbon::parse($reunion->fecha)->format('j') }} de {{ ucfirst(\Carbon\Carbon::parse($reunion->fecha)->translatedFormat('F')) }} de {{ \Carbon\Carbon::parse($reunion->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($reunion->hora_final)->format('H:i') }}
                                                        </p>

                                                        <p class="mb-3">Estado Reunión: <span class="fs-12 mb-1 fw-semibold
                                                            @if($reunion->estado === 'realizada' || $reunion->estado === 'realizada-sin-costo') text-success 
                                                            @elseif($reunion->estado === 'pendiente') text-secondary
                                                            @elseif($reunion->estado === 'cancelada') text-danger
                                                            @endif">
                                                              {{ $estadoReunionLabel }}
                                                        </span>
                                                        </p>                                                    
                                                        
                                                        <p class="mb-0">Valor : 
                                                            <span class="fs-12 mb-1 text-muted">${{ number_format($reunion->valor, 0, ',', '.') }}</span>
                                                        </p>
                                                        <p class="mb-0">Notas :
                                                            <span class="fs-12 mb-1 text-muted">{{ empty($reunion->notas) ? 'No hay notas todavía.' : $reunion->notas }}</span>
                                                        </p>
                                                    </div>                                            
                                                </div> 
                                            </div>
                                        </div>
                                    </div>
                                  
                                    @endforeach
                                  
                                </div>
                            
                            </div>
                            <div class="tab-pane fade p-0 border-0 h-100" id="pagos-tab-pane"
                                role="tabpanel" aria-labelledby="pagos-tab" tabindex="0">
                                <div class="row d-flex align-items-stretch">
                                    @foreach ($pagosPaciente as $pago)
                                            <div class="col-md-6 d-flex">
                                                <a href="{{ route('pagos.show', $pago->id_pago) }}" class="card custom-card flex-fill
                                                    @if($pago->estado === 'atrasado') task-pending-card
                                                    @elseif($pago->estado === 'pendiente') task-pending-card
                                                    @elseif($pago->estado === 'pagado') task-completed-card
                                                    @endif">
                                                    <div class="card-body">
                                                        <div class="d-flex justify-content-between flex-wrap gap-2">
                                                            <div>
                                                                <p class="fw-semibold mb-3 d-flex align-items-center">
                                                                    <i class="ri-money-dollar-box-fill fs-16 op-5 me-1 text-muted"></i>
                                                                    {{ ucfirst(\Carbon\Carbon::parse($pago->mes)->translatedFormat('F')) }} - {{ $pago->paciente->nombre }}
                                                                </p>
                                                                <p class="mb-2">Valor Total :
                                                                    <span class="fs-12 mb-1 text-muted">{{ '$' . number_format($pago->valor_total, 0, ',', '.') }}</span>
                                                                </p>
                                                                <p class="mb-2">Estado Pago: <span class="fs-12 mb-1 fw-semibold
                                                                    @if($pago->estado === 'atrasado') text-warning
                                                                    @elseif($pago->estado === 'pendiente') text-secondary
                                                                    @elseif($pago->estado === 'pagado') text-success
                                                                    @endif">
                                                                      {{ ucfirst($pago->estado) }}
                                                                </span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                    @endforeach
                                </div>
                            
                            </div>
                            <div class="tab-pane fade p-0 border-0 h-100" id="sesionesPasadas-tab-pane"
                                role="tabpanel" aria-labelledby="sesionesPasadas-tab" tabindex="0">
                                @php
                                    $sesionesRestoAnio = $estadoSesiones->filter(function($estado) {
                                        return !\Carbon\Carbon::parse($estado->fecha)->isCurrentMonth();
                                    });
                                @endphp
                                <div class="row d-flex align-items-stretch">
                                    @forelse ($sesionesRestoAnio as $estado)
                                    <div class="col-md-6 d-flex">
                                        <div class="card custom-card flex-fill
                                            @if(in_array($estado->estado, \App\Models\EstadoSesion::HECHAS)) task-completed-card
                                            @elseif($estado->estado === 'pendiente') task-pending-card
                                            @elseif($estado->estado === 'cancelada') task-inprogress-card
                                            @elseif($estado->estado === 'no avisó') task-inprogress-card
                                            @endif"
                                            data-bs-toggle="modal" data-bs-target="#editEstado{{ $estado->id_estado }}">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between flex-wrap gap-2">
                                                    <div>
                                                        <p class="fw-semibold mb-3 d-flex align-items-center">
                                                            <a><i class="ri-attachment-line fs-16 op-5 me-1 text-muted"></i></a>
                                                            {{ ucfirst(\Carbon\Carbon::parse($estado->fecha)->translatedFormat('l')) }} {{ \Carbon\Carbon::parse($estado->fecha)->format('j') }} de {{ ucfirst(\Carbon\Carbon::parse($estado->fecha)->translatedFormat('F')) }} de {{ \Carbon\Carbon::parse($estado->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($estado->hora_final)->format('H:i') }}
                                                        </p>

                                                        <p class="mb-3">Estado Sesión: <span class="fs-12 mb-1 fw-semibold
                                                            @if(in_array($estado->estado, \App\Models\EstadoSesion::HECHAS)) text-success 
                                                            @elseif($estado->estado === 'pendiente') text-secondary
                                                            @elseif($estado->estado === 'cancelada') text-danger
                                                            @elseif($estado->estado === 'no avisó') text-warning
                                                            @endif">
                                                              {{ \App\Models\EstadoSesion::etiqueta($estado->estado) }}
                                                        </span>
                                                        </p>                                                    
                                                        
                                                        <p class="mb-0">Notas : 
                                                            <span class="fs-12 mb-1 text-muted">{{ empty($estado->notas) ? 'No hay notas todavía.' : $estado->notas }}</span>
                                                        </p>
                                                    </div>                                            
                                                </div> 
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="col-12">
                                        <div class="alert alert-info mb-0">
                                            <i class="ri-information-line me-1"></i>No hay más sesiones registradas para el año {{ $currentYear }}.
                                        </div>
                                    </div>
                                    @endforelse
                                  
                                </div>
                            
                            </div>    
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->

</div>
<!-- Modals de Edicion, Creacion y Asignacion -->
@include('pages.modals.sesionesHistoricas')
@include('pages.modals.editSesion')
@include('pages.modals.createEspecialista')
@include('pages.modals.asignarEspecialista')
@include('pages.modals.createTutor')
@include('pages.modals.editTutor')
@include('pages.modals.editPaciente')
@include('pages.modals.editEstado')
@include('pages.modals.agendarReunion')
@include('pages.modals.editReunion')
@include('pages.modals.agendarSesion')
@include('pages.modals.editPagoPac')
@include('pages.modals.agregarSesionAnual')

@endsection

@section('scripts')

        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#humanfrienndlydate", {
            locale: "es",
        });
    });

            function formatRUT(input) {
                let value = input.value.replace(/\./g, '').replace('-', '');
                if (value.length > 1) {
                    value = value.slice(0, -1).replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '-' + value.slice(-1);
                }
                input.value = value;
            }
        
            function formatCurrency(input) {
                let value = input.value.replace(/\D/g, '');
                input.value = value;
            }
        
            function addPrefix(input) {
                if (!input.value.startsWith('+569')) {
                    input.value = '+569' + input.value.replace(/^\+569/, '');
                }
            }
        
            function addPrefixToPlaceholder(input) {
                if (input.placeholder !== '+569') {
                    input.placeholder = '+569';
                }
            }
        </script>   

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const editPacienteModal = document.getElementById('editPaciente');
                editPacienteModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const paciente = @json($paciente);

                    // Asignar valores a los campos del modal
                    document.getElementById('nombre').value = paciente.nombre;
                    document.getElementById('humanfrienndlydate').value = new Date(paciente.fecha_nacimiento).toISOString().split('T')[0];
                    document.getElementById('curso').value = paciente.curso;
                    document.getElementById('colegio').value = paciente.colegio;
                    document.getElementById('rut').value = paciente.rut;
                    document.getElementById('sexo').value = paciente.sexo;
                    document.getElementById('direccion').value = paciente.direccion;
                    document.getElementById('info_adicional').value = paciente.info_adicional;
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const editSesionModal = document.getElementById('editSesion');
                editSesionModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                });
            });
            


           
        </script>






@endsection
