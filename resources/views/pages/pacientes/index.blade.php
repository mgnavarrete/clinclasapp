@extends('layouts.master')

@section('styles')
<style>
    .alumno-cover { background: linear-gradient(135deg, #1F4E6B 0%, #3F8A9C 55%, #8FC1B5 100%); }
</style>
      
@endsection

@section('content')

@php
    \Carbon\Carbon::setLocale('es');

@endphp

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Listado de Alumnos</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('index') }}">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Alumnos</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header Close -->
    <div class="row mt-4">
        <div class="col-xl-12">
            <div class="team-members" id="team-members">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-body">
                                <div class="team-header">
                                    <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between">
                                        <div class="h5 fw-semibold mb-0">Alumnos <span class="badge bg-primary-transparent fs-12 align-middle" id="totalAlumnos">{{ $pacientes->total() }}</span></div>
                                        <div class="d-flex align-items-center">
                                            <form action="{{ route('pacientes.index') }}" method="GET" class="d-flex gap-2" id="filtrosAlumnos" role="search">
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light border-0"><i class="ri-search-line text-muted"></i></span>
                                                    <input type="text" inputmode="search" name="search" class="form-control bg-light border-0 text-start" placeholder="Nombre, colegio o curso" aria-label="Buscar alumno" value="{{ request('search') }}" autocomplete="off">
                                                </div>
                                                <select name="dia" class="form-select bg-light border-0" aria-label="Filtrar por día" style="max-width: 9.5rem;">
                                                    <option value="">Todos los días</option>
                                                    @foreach (['lunes', 'martes', 'miércoles', 'jueves', 'viernes'] as $d)
                                                        <option value="{{ $d }}" @selected(request('dia') === $d)>{{ ucfirst($d) }}</option>
                                                    @endforeach
                                                </select>
                                                <noscript><button class="btn btn-light" type="submit">Buscar</button></noscript>
                                            </form>
                                            <a href="{{ route('pacientes.form') }}" class="btn btn-primary ms-2 text-nowrap"><i class="ti ti-user-plus me-1"></i><span class="d-none d-sm-inline">Nuevo alumno</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12" id="listaAlumnos" aria-live="polite"><div class="row">
                    @if($pacientes->isEmpty())
                        <div class="col-12">
                            <div class="alert alert-warning text-center mb-3" role="alert">
                                {{ (request('search') || request('dia')) ? 'No hay alumnos que coincidan con la búsqueda.' : 'Aún no tienes alumnos inscritos.' }}
                            </div>
                        </div>
                    @else
                        @foreach ($pacientes as $paciente)
                        @php
                        $apoderadosPaciente = $paciente->tutores;
                        $edadPaciente = \Carbon\Carbon::parse($paciente->fecha_nacimiento)->age;
                        // Sesión vigente: la del año en curso que no esté eliminada (tipo null = eliminada)
                        $sesionesVigentes = $sesiones->where('id_paciente', $paciente->id_paciente)->whereNotNull('tipo');
                        // Si se filtra por día, muestra la sesión de ese día
                        if (request('dia')) {
                            $sesionesVigentes = $sesionesVigentes->where('dia_semana', request('dia'))->whenEmpty(fn () => $sesiones->where('id_paciente', $paciente->id_paciente)->whereNotNull('tipo'));
                        }
                        $sesion = $sesionesVigentes->where('year', now('America/Santiago')->year)->sortByDesc('id_sesion')->first()
                            ?? $sesionesVigentes->sortByDesc('year')->first();
                        $tieneHorario = $sesion && $sesion->dia_semana && $sesion->dia_semana !== 'no definido' && $sesion->hora_inicio !== '00:00:00';
                        @endphp
                        <div class="col-xxl-4 col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <div class="card custom-card team-member-card" style="height: 280px;">
                                <div class="teammember-cover-image">
                                    <div class="card-img-top alumno-cover"></div>
                                    <x-avatar :nombre="$paciente->nombre" size="avatar-xl" class="fs-18" />
                                </div>
                                <div class="card-body p-0">
                                    <div class="d-flex flex-wrap align-item-center mt-0 justify-content-between border-bottom p-3">
        
                                        <div style="margin-left: 4.5rem;">
                                            <p class="mb-1 fw-semibold fs-17">
                                                <a href="{{ route('pacientes.show', $paciente->id_paciente) }}">{{ $paciente->nombre }}</a>
                                            </p>
                                            <p class="mb-0 fs-12 text-muted text-break">
                                                {{ $edadPaciente }} años
                                            </p>
                                            <p class="mb-0 fs-12 text-muted text-break">
                                                {{$paciente->curso}}, {{$paciente->colegio}}
                                            </p>
                                        </div>
                                        {{-- <div class="dropdown">
                                            <button class="btn btn-sm btn-icon btn-light btn-wave waves-effect waves-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ti ti-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="javascript:void(0);">Ver</a></li>
                                                <li><a class="dropdown-item" href="javascript:void(0);">Editar</a></li>
            
                                            </ul>
                                        </div> --}}
                                    </div>
                                    <div class="team-member-stats d-sm-flex justify-content-evenly">
                                        <div class="text-center p-3 my-auto">
                                            <p class="fw-semibold mb-0">Día</p>
                                            <span class="text-muted fs-12">
                                                {{ $tieneHorario ? ucfirst($sesion->dia_semana) : 'Sin definir' }}
                                            </span>
                                        </div>
                                        <div class="text-center p-3 my-auto">
                                            <p class="fw-semibold mb-0">Hora</p>
                                            <span class="text-muted fs-12">
                                                {{ $tieneHorario ? \Carbon\Carbon::parse($sesion->hora_inicio)->format('H:i') : '—' }}
                                            </span>
                                        </div>
                                        <div class="text-center p-3 my-auto">
                                            <p class="fw-semibold mb-0">Valor</p>
                                            <span class="text-muted fs-12">
                                                {{ $sesion && $sesion->valor ? '$' . number_format($sesion->valor, 0, ',', '.') : '—' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif
                    <div class="d-flex justify-content-end">
                        @if ($pacientes->hasPages())
                        <nav aria-label="Páginas de alumnos">
                            <ul class="pagination mb-3">
                                {{-- Previous Page Link --}}
                                @if ($pacientes->onFirstPage())
                                <li class="page-item disabled"><a class="page-link" href="javascript:void(0);">Anterior</a></li>
                                @else
                                <li class="page-item"><a class="page-link" href="{{ $pacientes->previousPageUrl() }}">Anterior</a></li>
                                @endif
    
                                {{-- Pagination Elements --}}
                                @foreach ($pacientes->links()->elements as $element)
                                {{-- "Three Dots" Separator --}}
                                @if (is_string($element))
                                <li class="page-item disabled"><a class="page-link" href="javascript:void(0);">{{ $element }}</a></li>
                                @endif
    
                                {{-- Array Of Links --}}
                                @if (is_array($element))
                                @foreach ($element as $page => $url)
                                @if ($page == $pacientes->currentPage())
                                <li class="page-item active"><a class="page-link" href="javascript:void(0);">{{ $page }}</a></li>
                                @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                @endif
                                @endforeach
                                @endif
                                @endforeach
    
                                {{-- Next Page Link --}}
                                @if ($pacientes->hasMorePages())
                                <li class="page-item"><a class="page-link" href="{{ $pacientes->nextPageUrl() }}">Siguiente</a></li>
                                @else
                                <li class="page-item disabled"><a class="page-link" href="javascript:void(0);">Siguiente</a></li>
                                @endif
                            </ul>
                        </nav>
                        @endif
                    </div>
                    </div></div>{{-- /#listaAlumnos --}}
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
@section('scripts')
<script>
    // Búsqueda instantánea: pide la misma página con los filtros y reemplaza solo la lista
    (function () {
        var form = document.getElementById('filtrosAlumnos');
        if (!form || !window.fetch) return;
        var timer, ultimo = null;
        function buscar() {
            var params = new URLSearchParams(new FormData(form));
            [...params.keys()].forEach(function (k) { if (!params.get(k)) params.delete(k); });
            var url = form.action + (params.toString() ? '?' + params : '');
            if (url === ultimo) return;
            ultimo = url;
            document.getElementById('listaAlumnos').style.opacity = .5;
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.text(); })
                .then(function (html) {
                    if (url !== ultimo) return; // llegó una respuesta vieja
                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    document.getElementById('listaAlumnos').innerHTML = doc.getElementById('listaAlumnos').innerHTML;
                    document.getElementById('totalAlumnos').textContent = doc.getElementById('totalAlumnos').textContent;
                    history.replaceState(null, '', url);
                })
                .catch(function () { form.submit(); })
                .finally(function () { document.getElementById('listaAlumnos').style.opacity = 1; });
        }
        form.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(buscar, 300); });
        form.addEventListener('submit', function (e) { e.preventDefault(); buscar(); });
    })();
</script>





    
@endsection
