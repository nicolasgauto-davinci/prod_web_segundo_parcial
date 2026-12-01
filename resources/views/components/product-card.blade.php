@props(['producto'])

@php
    //Soporta tanto imágenes iniciales en public/img/ como nuevas subidas en storage/
    $rutaImagen = str_starts_with($producto->imagen, 'productos/')
        ? asset('storage/' . $producto->imagen)
        : asset('img/' . $producto->imagen);
@endphp

<article>
    <a href="{{ route('productos.show', $producto->id) }}">
        <img src="{{ $rutaImagen }}" alt="{{ $producto->nombre }}">
        <p class="nombreProducto"><strong>{{ $producto->nombre }}</strong></p>
        <p class="marcaProducto"><i>{{ $producto->marca->nombre ?? 'Sin marca' }}</i></p>
        <p class="precioProducto"><b>$ {{ number_format($producto->precio, 0, ',', '.') }}</b></p>
        <x-rating :valor="$producto->comentarios_avg_ranking ?? 0" />
    </a>
</article>