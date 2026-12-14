{{-- Mensajes de una sola vez (después de guardar) que public/js/clinclas.js muestra como aviso --}}
@php
    $clinclasFlash = array_filter([
        'success' => session('success'),
        'warning' => session('warning'),
        'error' => session('error') ?: ($errors->any() ? $errors->first() : null),
    ]);
@endphp
<script>window.__clinclasFlash = @json($clinclasFlash);</script>
