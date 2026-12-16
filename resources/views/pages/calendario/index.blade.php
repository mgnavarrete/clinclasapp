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
  @include('pages.modals.editEventoCal')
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
            nowIndicator: true,
            height: window.innerWidth < 768 ? 'auto' : undefined, // en celular la lista crece en vez de tener scroll interno
            scrollTime: String(Math.max(8, new Date().getHours() - 1)).padStart(2, '0') + ':00:00',
            // Solo se piden los eventos del rango visible
            events: {
                url: @json(route('calendario.eventos')),
                failure: function () { clinclasAviso('error', 'No se pudo cargar la agenda. Revisa tu conexión.'); }
            },
            loading: function (cargando) { calendarEl.style.opacity = cargando ? .6 : 1; },
            // Arrastrar o estirar para reagendar
            editable: window.innerWidth >= 768,
            eventDurationEditable: true,
            eventDrop: moverEvento,
            eventResize: moverEvento,
            eventClick: function (info) {
                var p = info.event.extendedProps;
                if (p.tipo === 'cumpleanos') { window.location = p.urlPaciente; return; }
                abrirModal(info.event);
            }
        });
        calendar.render();

        var estados = {
            sesion: [['pendiente', 'Pendiente'], ['realizada', 'Realizada'], ['realizada-pagada', 'Pagada por adelantado'], ['realizada-sin-costo', 'Sin costo'], ['no avisó', 'No avisó'], ['cancelada', 'Cancelada']],
            reunion: [['pendiente', 'Pendiente'], ['realizada', 'Realizada'], ['realizada-sin-costo', 'Sin costo'], ['cancelada', 'Cancelada']]
        };
        var hora = function (d) { return d ? d.toLocaleTimeString('es-CL', { hour: '2-digit', minute: '2-digit' }) : ''; };

        function abrirModal(ev) {
            var p = ev.extendedProps, modal = document.getElementById('editEventoCal');
            modal.querySelector('form').action = p.urlGuardar;
            modal.querySelector('#editEventoCalTitulo').textContent = (p.tipo === 'reunion' ? 'Reunión · ' : 'Sesión · ') + p.paciente;
            modal.querySelector('#editEventoCalCuando').textContent =
                ev.start.toLocaleDateString('es-CL', { weekday: 'long', day: 'numeric', month: 'long' }) + ', ' + hora(ev.start) + '–' + hora(ev.end);
            modal.querySelector('#editEventoCalNotas').value = p.notas || '';
            modal.querySelector('#editEventoCalFicha').href = p.urlPaciente;
            var cont = modal.querySelector('#editEventoCalEstados');
            cont.innerHTML = '';
            estados[p.tipo].forEach(function (e, i) {
                var id = 'estadoCal' + i;
                cont.insertAdjacentHTML('beforeend',
                    '<input type="radio" class="btn-check" name="estado" id="' + id + '" value="' + e[0] + '"' + (p.estado === e[0] ? ' checked' : '') + '>' +
                    '<label class="btn btn-sm btn-outline-primary" for="' + id + '">' + e[1] + '</label>');
            });
            bootstrap.Modal.getOrCreateInstance(modal).show();
        }

        function moverEvento(info) {
            var ev = info.event, p = ev.extendedProps;
            var pad = function (n) { return String(n).padStart(2, '0'); };
            var fecha = ev.start.getFullYear() + '-' + pad(ev.start.getMonth() + 1) + '-' + pad(ev.start.getDate());
            var hms = function (d) { return pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':00'; };
            var fin = ev.end || new Date(ev.start.getTime() + 45 * 60000);
            fetch(p.urlMover, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                           'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ fecha: fecha, hora_inicio: hms(ev.start), hora_final: hms(fin) })
            }).then(function (r) {
                if (!r.ok) throw new Error();
                clinclasAviso('success', p.paciente + ' quedó el ' + ev.start.toLocaleDateString('es-CL', { weekday: 'long', day: 'numeric' }) + ' a las ' + hora(ev.start) + '.');
            }).catch(function () {
                info.revert();
                clinclasAviso('error', 'No se pudo reagendar. Intenta de nuevo.');
            });
        }
    });
</script>
@include('pages.modals.agendarReunionCal')
@include('pages.modals.agendarSesionCal')
@endsection

@section('scripts')





    
@endsection
