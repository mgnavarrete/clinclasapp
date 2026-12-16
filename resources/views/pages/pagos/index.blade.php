@extends('layouts.master')

@section('content')
@php
    \Carbon\Carbon::setLocale('es');
    $dinero = fn ($n) => '$' . number_format((float) $n, 0, ',', '.');
    $t = fn ($estado, $campo) => $totales[$estado]->$campo ?? 0;
    $filtros = ['por-cobrar' => 'Por cobrar', 'atrasado' => 'Atrasados', 'pendiente' => 'Pendientes', 'pagado' => 'Pagados', 'todos' => 'Todos'];
@endphp

<div class="container-fluid">
    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between my-4">
        <div>
            <h1 class="page-title fw-semibold fs-18 mb-0">Pagos</h1>
            <span class="text-muted fs-13">Cobros mensuales de tus alumnos</span>
        </div>
        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#genPagos">
            <i class="ri-add-circle-line me-1"></i>Generar pagos del mes
        </button>
    </div>

    {{-- Resumen --}}
    <div class="row">
        <div class="col-6 col-lg-4 cc-kpi">
            <div class="card custom-card cc-resumen" style="--c: #D9675B">
                <div class="card-body">
                    <div class="text-muted fs-13">Atrasados</div>
                    <div class="fs-20 fw-bold">{{ $dinero($t('atrasado', 'monto')) }}</div>
                    <div class="fs-12 text-muted">{{ $t('atrasado', 'n') }} {{ $t('atrasado', 'n') == 1 ? 'pago' : 'pagos' }} · más de 2 meses</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4 cc-kpi">
            <div class="card custom-card cc-resumen" style="--c: #E9B44C">
                <div class="card-body">
                    <div class="text-muted fs-13">Pendientes</div>
                    <div class="fs-20 fw-bold">{{ $dinero($t('pendiente', 'monto')) }}</div>
                    <div class="fs-12 text-muted">{{ $t('pendiente', 'n') }} {{ $t('pendiente', 'n') == 1 ? 'pago' : 'pagos' }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4 cc-kpi">
            <div class="card custom-card cc-resumen" style="--c: #2E9A78">
                <div class="card-body">
                    <div class="text-muted fs-13">Pagados</div>
                    <div class="fs-20 fw-bold">{{ $dinero($t('pagado', 'monto')) }}</div>
                    <div class="fs-12 text-muted">{{ $t('pagado', 'n') }} {{ $t('pagado', 'n') == 1 ? 'pago' : 'pagos' }}{{ $monthFilter === 'todos' ? ' en total' : '' }}</div>
                    @if ($adelantado > 0)
                        <div class="fs-12 fw-semibold" style="color: #1F7A5E;">+ {{ $dinero($adelantado) }} en sesiones pagadas por adelantado</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card custom-card">
        {{-- Filtros --}}
        <div class="card-header d-block">
            <form method="GET" action="{{ route('pagos.index') }}" id="filtrosPagos" class="d-flex flex-wrap gap-2 align-items-center">
                <div class="input-group" style="max-width: 16rem;">
                    <span class="input-group-text bg-light border-0"><i class="ri-search-line text-muted"></i></span>
                    <input type="text" name="search" value="{{ $search }}" class="form-control bg-light border-0" placeholder="Buscar alumno" aria-label="Buscar alumno">
                </div>
                <select name="month_filter" class="form-select bg-light border-0" style="max-width: 11rem;" aria-label="Mes" onchange="this.form.submit()">
                    <option value="todos">Todos los meses</option>
                    @foreach ($meses as $mes)
                        <option value="{{ $mes }}" @selected($monthFilter === $mes)>{{ ucfirst(\Carbon\Carbon::parse($mes)->translatedFormat('F Y')) }}</option>
                    @endforeach
                </select>
                <input type="hidden" name="estado" value="{{ $estadoFiltro }}">
                <div class="cc-chips ms-lg-auto" role="tablist" aria-label="Estado">
                    @foreach ($filtros as $valor => $texto)
                        <a href="{{ request()->fullUrlWithQuery(['estado' => $valor]) }}" class="cc-chip {{ $estadoFiltro === $valor ? 'activo' : '' }}"
                           @if ($estadoFiltro === $valor) aria-current="true" @endif>{{ $texto }}</a>
                    @endforeach
                </div>
            </form>
        </div>

        {{-- Lista --}}
        <form method="POST" action="{{ route('pagos.marcarPagados') }}" id="formMarcarPagados">
            @csrf
            <div class="card-body p-0">
                @forelse ($pagos as $pago)
                    @php
                        $apoderado = $pago->paciente->tutores->first(fn ($t) => \App\Support\Telefono::whatsapp($t->telefono));
                        $mesTexto = \Carbon\Carbon::parse($pago->mes)->translatedFormat('F');
                        $wa = null;
                        if ($apoderado && $pago->estado !== 'pagado' && $pago->valor_total > 0) {
                            $nombreApoderado = explode(' ', trim($apoderado->nombre))[0];
                            $mensaje = "Hola {$nombreApoderado}, ¿cómo estás? Te escribo para recordarte el pago de las sesiones de "
                                . explode(' ', trim($pago->paciente->nombre))[0] . " correspondiente a {$mesTexto}, por un total de "
                                . $dinero($pago->valor_total) . ". ¡Muchas gracias! Saludos, {$profesional}.";
                            $wa = \App\Support\Telefono::whatsapp($apoderado->telefono) . '?text=' . rawurlencode($mensaje);
                        }
                        $badge = ['atrasado' => 'bg-danger', 'pendiente' => 'bg-warning', 'pagado' => 'bg-success'][$pago->estado] ?? 'bg-light';
                    @endphp
                    <div class="cc-pago d-flex align-items-center gap-3 px-3 py-3 {{ $pago->estado === 'atrasado' ? 'cc-pago-atrasado' : '' }}">
                        @if ($pago->estado !== 'pagado')
                            <input class="form-check-input flex-shrink-0 cc-sel" type="checkbox" name="pagos[]" value="{{ $pago->id_pago }}"
                                   aria-label="Seleccionar pago de {{ $pago->paciente->nombre }}, {{ $mesTexto }}">
                        @else
                            <i class="ri-checkbox-circle-fill text-success fs-18 flex-shrink-0" aria-hidden="true"></i>
                        @endif
                        <x-avatar :nombre="$pago->paciente->nombre" size="avatar-md" class="d-none d-sm-inline-flex" />
                        <a href="{{ route('pagos.show', $pago->id_pago) }}" class="flex-fill text-reset" style="min-width: 0;">
                            <div class="fw-semibold text-truncate">{{ $pago->paciente->nombre }}</div>
                            <div class="fs-12 text-muted">
                                {{ ucfirst($mesTexto) }} {{ \Carbon\Carbon::parse($pago->mes)->year }}
                                @if ($pago->estado === 'pagado' && $pago->fecha_pagado)
                                    · pagado el {{ \Carbon\Carbon::parse($pago->fecha_pagado)->translatedFormat('j M') }}
                                @endif
                            </div>
                        </a>
                        <div class="text-end">
                            <div class="fw-semibold">{{ $dinero($pago->valor_total) }}</div>
                            <span class="badge {{ $badge }}">{{ ucfirst($pago->estado) }}</span>
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            @if ($wa)
                                <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-sm btn-success-light" title="Enviar recordatorio por WhatsApp a {{ $apoderado->nombre }}" aria-label="Recordatorio por WhatsApp a {{ $apoderado->nombre }}">
                                    <i class="ri-whatsapp-line"></i><span class="d-none d-xl-inline ms-1">Recordar</span>
                                </a>
                            @elseif ($pago->estado !== 'pagado' && $pago->valor_total > 0)
                                <span class="btn btn-sm btn-light disabled" title="El apoderado no tiene teléfono registrado"><i class="ri-whatsapp-line"></i></span>
                            @endif
                            <a href="{{ route('pagos.show', $pago->id_pago) }}" class="btn btn-sm btn-light" title="Ver detalle" aria-label="Ver detalle del pago"><i class="ri-arrow-right-s-line"></i></a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 px-3">
                        <i class="ri-checkbox-circle-line fs-40 text-success d-block mb-2"></i>
                        <div class="fw-semibold">{{ $estadoFiltro === 'por-cobrar' ? '¡Todo al día! No hay pagos por cobrar.' : 'No hay pagos con estos filtros.' }}</div>
                        <div class="text-muted fs-13">Usa “Generar pagos del mes” cuando cierres el mes.</div>
                    </div>
                @endforelse
            </div>

            {{-- Barra que aparece al seleccionar --}}
            <div class="cc-barra-seleccion" id="barraSeleccion" hidden>
                <label class="d-flex align-items-center gap-2 mb-0 cursor-pointer">
                    <input class="form-check-input mt-0" type="checkbox" id="selTodos"> <span id="selTexto"></span>
                </label>
                <button type="submit" class="btn btn-success btn-sm"><i class="ri-check-double-line me-1"></i>Marcar como pagados</button>
            </div>
        </form>
    </div>
</div>
@include('pages.modals.genPago')
@endsection

@section('scripts')
<script>
    (function () {
        var form = document.getElementById('formMarcarPagados');
        var barra = document.getElementById('barraSeleccion');
        var todos = document.getElementById('selTodos');
        var sels = function () { return [...form.querySelectorAll('.cc-sel')]; };
        function actualizar() {
            var n = sels().filter(function (c) { return c.checked; }).length;
            barra.hidden = n === 0;
            document.getElementById('selTexto').textContent = n === 1 ? '1 seleccionado' : n + ' seleccionados';
            todos.checked = n === sels().length;
            todos.indeterminate = n > 0 && n < sels().length;
        }
        form.addEventListener('change', function (e) {
            if (e.target === todos) sels().forEach(function (c) { c.checked = todos.checked; });
            actualizar();
        });
        form.addEventListener('submit', function (e) {
            var n = sels().filter(function (c) { return c.checked; }).length;
            if (!confirm(n === 1 ? '¿Marcar 1 pago como pagado?' : '¿Marcar ' + n + ' pagos como pagados?')) {
                e.preventDefault();
                e.stopImmediatePropagation();
            }
        }, true);
    })();
</script>
@endsection
