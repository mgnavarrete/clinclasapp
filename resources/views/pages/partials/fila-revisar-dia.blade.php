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
</div>
