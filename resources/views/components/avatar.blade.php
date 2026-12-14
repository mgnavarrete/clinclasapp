{{--
    Avatar con iniciales y un color fijo por nombre (no depende de imágenes externas).
    Uso: <x-avatar :nombre="$paciente->nombre" size="avatar-xl" class="me-3" />
--}}
@props(['nombre' => '', 'size' => 'avatar-md'])
@php
    $palabras = preg_split('/\s+/u', trim((string) $nombre), -1, PREG_SPLIT_NO_EMPTY);
    $iniciales = mb_strtoupper(
        collect($palabras)->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode('')
    ) ?: '?';
    // Colores de la marca (fondo, texto) con contraste suficiente
    $paleta = [
        ['#1F4E6B', '#FFFFFF'], // azul petróleo
        ['#3F8A9C', '#FFFFFF'], // turquesa
        ['#D9675B', '#FFFFFF'], // coral
        ['#F2C26B', '#3A2A05'], // mostaza
        ['#8FC1B5', '#12352D'], // salvia
        ['#9C6B98', '#FFFFFF'], // lila
    ];
    [$fondo, $texto] = $paleta[crc32((string) $nombre) % count($paleta)];
@endphp
<span {{ $attributes->merge(['class' => "avatar avatar-rounded $size fw-semibold"]) }}
      style="background-color: {{ $fondo }}; color: {{ $texto }};"
      role="img" aria-label="{{ $nombre }}">{{ $iniciales }}</span>
