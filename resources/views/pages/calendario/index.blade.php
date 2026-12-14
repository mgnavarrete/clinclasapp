@extends('layouts.master')

@section('styles')
<!-- DATE & TIME PICKER JS -->
<script src="{{asset('build/assets/libs/flatpickr/flatpickr.min.js')}}"></script>
<script src="{{asset('build/assets/libs/flatpickr/l10n/es.js')}}"></script>
@vite('resources/assets/js/date&time_pickers.js')

<!-- FULL CALENDAR CSS -->
<link rel="stylesheet" href="{{asset('build/assets/libs/fullcalendar/main.min.css')}}">
<style>
    .fc-event {
        cursor: pointer;
    }
</style>
@endsection


@section('content')

@php
    \Carbon\Carbon::setLocale('es');
    $hrInicio = '07:00:00';
    $hrFin = '08:30:00';
    $currentYear = now()->year; // Obtener el año actual
@endphp

<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Calendario</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('index')}}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Calendario</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header Close -->

    <!-- Start::row-1 -->
    <div class="row">
                <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <div class="card-title mb-2">Agenda</div>
                        <div class="cc-leyenda">
                            <span style="--c:#3F8A9C">Sesión pendiente</span>
                            <span style="--c:#9C6B98">Reunión pendiente</span>
                            <span style="--c:#2E9A78">Realizada</span>
                            <span style="--c:#D9675B">Cancelada / no avisó</span>
                            <span style="--c:#E9B44C">Cumpleaños</span>
                        </div>
                    </div>
                    <div class="dropdown ms-2">
                        <button class="btn btn-light btn-wave waves-effect waves-light px-2 w-100" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ri-add-line align-middle me-1 fw-semibold d-inline-block fs-18"></i>Agendar
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#agendarReunion">Agendar Reunión</a></li>
                            <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#agendarSesion">Agendar Sesión</a></li>

                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div id='calendar2'></div>
                </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->
  </div>
  @include('pages.modals.editReunionCal')
  @include('pages.modals.editEstadoCal')
@endsection

@section('scripts')

<!-- MOMENT JS -->
<script src="{{asset('build/assets/libs/moment/moment.js')}}"></script>

<!-- FULLCALENDAR JS -->
<script src="{{asset('build/assets/libs/fullcalendar/main.min.js')}}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar2');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'es',
            firstDay: 1,
            initialView: window.innerWidth < 768 ? 'listWeek' : 'timeGridWeek',
            headerToolbar: window.innerWidth < 768 ? {
                left: 'prev,next',
                center: 'title',
                right: 'today listWeek,dayGridMonth'
            } : {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
            },
            buttonText: {
                today: 'Hoy',
                month: 'Mes',
                week: 'Semana',
                day: 'Día',
                list: 'Lista'
 
            },
            slotMinTime: '08:00:00',
            slotMaxTime: '19:30:00',
            slotDuration: '00:10:00',
            slotLabelInterval: '00:15',
            displayEventTime: true,
            titleFormat: {
                month: 'long',
                year: 'numeric'
            },
            events: [
                @foreach($estadoSesiones as $sesion)
                {
                    title: @json('📓 ' . $sesion->sesion->paciente->nombre),
                    start: '{{ $sesion->fecha }}T{{ $sesion->hora_inicio }}',
                    end: '{{ $sesion->fecha }}T{{ $sesion->hora_final }}',
                    color: '{{ $sesion->estado == "cancelada" || $sesion->estado == "no avisó" ? "#D9675B" : ($sesion->estado == "realizada" ? "#2E9A78" : "#3F8A9C") }}',
                    display: 'block',
                    id: '{{ $sesion->id_estado }}',
                    tipo: 'sesion'
                    
                },
                @endforeach
                @foreach($reuniones as $reunion)
                {
                    title: @json('📋 ' . $reunion->paciente->nombre),
                    start: '{{ $reunion->fecha }}T{{ $reunion->hora_inicio }}',
                    end: '{{ $reunion->fecha }}T{{ $reunion->hora_final }}',
                    color: '{{ $reunion->estado == "cancelada" ? "#D9675B" : (in_array($reunion->estado, ["realizada", "realizada-sin-costo"]) ? "#2E9A78" : "#9C6B98") }}',
                    display: 'block',
                    id: '{{ $reunion->id_reunion }}',
                    tipo: 'reunion'
                },
                @endforeach
                @foreach($pacientes as $paciente)
                {
                    title: @json('🎂 ' . $paciente->nombre),
                    start: '{{ $currentYear }}-{{ \Carbon\Carbon::parse($paciente->fecha_nacimiento)->format("m-d") }}',
                    color: '#E9B44C',
                    textColor: '#3A2A05',
                    display: 'block',
                    allDay: true
                },
                @endforeach
            ],
            eventClick: function(info) {
                if (info.event.extendedProps.tipo === 'reunion') {
                    var modalIdCal = '#editReunion' + info.event.id;
                    var modalCal = new bootstrap.Modal(document.querySelector(modalIdCal));
                    modalCal.show();
                } else if (info.event.extendedProps.tipo === 'sesion') {
                    var modalIdEstado = '#editEstado' + info.event.id;
                    var modalEstado = new bootstrap.Modal(document.querySelector(modalIdEstado));
                    modalEstado.show();
                }
            } 
        });
        calendar.render();
    });
</script>
@include('pages.modals.agendarReunionCal')
@include('pages.modals.agendarSesionCal')
@endsection

@section('scripts')





    
@endsection
