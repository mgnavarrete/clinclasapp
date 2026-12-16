{{--
    Botones para marcar una sesión o reunión con un clic.
    Parámetros: $tipo ('sesion'|'reunion'), $id, $estado (actual), $notas,
    $volver ('inicio' por defecto | 'ficha'): a qué página vuelve después de guardar
--}}
@php
    $enFicha = ($volver ?? 'inicio') === 'ficha';
    $ruta = $tipo === 'sesion'
        ? route($enFicha ? 'estado.update' : 'estado.updateIdx', $id)
        : route($enFicha ? 'reuniones.update' : 'reuniones.updateIdx', $id);
    $opciones = $tipo === 'sesion'
        ? ['realizada' => ['ti-check', 'success', 'Realizada'], 'no avisó' => ['ti-user-off', 'secondary', 'No avisó'], 'cancelada' => ['ti-x', 'danger', 'Cancelada']]
        : ['realizada' => ['ti-check', 'success', 'Realizada'], 'realizada-sin-costo' => ['ti-gift', 'secondary', 'Sin costo'], 'cancelada' => ['ti-x', 'danger', 'Cancelada']];
@endphp
<div class="cc-acciones d-flex flex-wrap gap-1">
    @foreach ($opciones as $valor => [$icono, $color, $texto])
        <form method="POST" action="{{ $ruta }}" class="m-0">
            @csrf
            <input type="hidden" name="estado" value="{{ $valor }}">
            <input type="hidden" name="notas" value="{{ $notas }}">
            <button type="submit"
                    class="btn btn-sm {{ $estado === $valor ? "btn-$color" : "btn-outline-$color" }}"
                    title="Marcar como {{ strtolower($texto) }}" aria-label="Marcar como {{ strtolower($texto) }}"
                    @if ($estado === $valor) aria-pressed="true" @endif>
                <i class="ti {{ $icono }}"></i><span class="d-none d-md-inline ms-1">{{ $texto }}</span>
            </button>
        </form>
    @endforeach
    @if ($tipo === 'sesion')
        @php $noSeCobra = ['realizada-pagada' => 'Pagada por adelantado', 'realizada-sin-costo' => 'Sin costo']; @endphp
        <div class="dropdown">
            <button type="button" class="btn btn-sm {{ isset($noSeCobra[$estado]) ? 'btn-success' : 'btn-outline-success' }} dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">{{ $noSeCobra[$estado] ?? 'No se cobra' }}</button>
            <ul class="dropdown-menu dropdown-menu-end">
                @foreach ($noSeCobra as $valor => $texto)
                    <li>
                        <form method="POST" action="{{ $ruta }}" class="m-0">
                            @csrf
                            <input type="hidden" name="estado" value="{{ $valor }}">
                            <input type="hidden" name="notas" value="{{ $notas }}">
                            <button type="submit" class="dropdown-item">Realizada · {{ strtolower($texto) }}</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
