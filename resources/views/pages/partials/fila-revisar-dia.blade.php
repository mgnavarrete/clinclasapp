{{-- Fila del modal "Revisar día": $tipo, $id, $estado, $hora, $paciente, $etiqueta, $opciones --}}
@php $campo = ($tipo === 'sesion' ? 'sesiones' : 'reuniones') . "[{$id}]"; @endphp
<div class="cc-fila-dia d-flex flex-wrap align-items-center gap-2 gap-md-3 px-3 px-md-4 py-2" data-fila data-original="{{ $estado }}">
    <div class="cc-hora text-center">
        <div class="fw-bold">{{ $hora }}</div>
        <div class="text-muted fs-11">{{ $etiqueta }}</div>
    </div>
    <a href="{{ route('pacientes.show', $paciente->id_paciente) }}" class="fw-semibold flex-fill text-truncate" style="min-width: 8rem;">{{ $paciente->nombre }}</a>
    <div class="btn-group btn-group-sm cc-estados" role="radiogroup" aria-label="Estado de {{ $paciente->nombre }}">
        @foreach ($opciones as $valor => $texto)
            @php $uid = "rd-{$tipo}-{$id}-" . \Illuminate\Support\Str::slug($valor); @endphp
            <input type="radio" class="btn-check" name="{{ $campo }}" id="{{ $uid }}" value="{{ $valor }}" @checked($estado === $valor)>
            <label class="btn cc-estado-{{ \Illuminate\Support\Str::slug($valor) }}" for="{{ $uid }}">{{ $texto }}</label>
        @endforeach
    </div>
    @if ($tipo === 'sesion')
        {{-- Solo aparece si la sesión se realizó. "Se cobra" es el mismo radio que "Realizada" --}}
        <div class="cc-cobro">
            <span class="text-muted fs-12">Cobro:</span>
            <label class="cc-chip" data-valor="realizada" for="rd-sesion-{{ $id }}-realizada">Se cobra</label>
            @foreach (['realizada-pagada' => 'Pagada por adelantado', 'realizada-sin-costo' => 'Sin costo'] as $valor => $texto)
                <input type="radio" class="btn-check" name="{{ $campo }}" id="rd-sesion-{{ $id }}-{{ $valor }}" value="{{ $valor }}" @checked($estado === $valor)>
                <label class="cc-chip" data-valor="{{ $valor }}" for="rd-sesion-{{ $id }}-{{ $valor }}">{{ $texto }}</label>
            @endforeach
        </div>
    @endif
</div>
