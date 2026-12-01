@props(['valor' => 0])

@php
    $redondeado = (int) round($valor);
@endphp

<div class="rating" aria-label="Valoración {{ number_format($valor, 1) }} de 5">
    @if ($valor > 0)
        @for ($i = 1; $i <= 5; $i++)
            <span>{{ $i <= $redondeado ? '★' : '☆' }}</span>
        @endfor
        <small>({{ number_format($valor, 1) }})</small>
    @else
        <small>Sin valoraciones</small>
    @endif
</div>