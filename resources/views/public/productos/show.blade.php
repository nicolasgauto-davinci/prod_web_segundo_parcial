@php
    $rutaImagen = str_starts_with($producto->imagen, 'productos/')
        ? asset('storage/' . $producto->imagen)
        : asset('img/' . $producto->imagen);
@endphp

<x-layouts.public :title="$producto->nombre">
    <p><a href="{{ route('productos.index') }}">Volver al catálogo</a></p>

    <article class="producto-superior">
        <div class="producto-imagen">
            <img src="{{ $rutaImagen }}" alt="{{ $producto->nombre }}" style="max-width: 350px;">
        </div>

        <div class="producto-info">
            <h2>{{ $producto->nombre }}</h2>
            <p class="precio-destacado"><b>$ {{ number_format($producto->precio, 0, ',', '.') }}</b></p>
            <x-rating :valor="$producto->comentarios_avg_ranking ?? 0" />
            <div class="caracteristicas">
                <p>Marca: {{ $producto->marca->nombre }}</p>
                <p>Modelo: {{ $producto->modelo }}</p>
            </div>
            <div class="descripcion-box">
                <p>{{ $producto->descripcion }}</p>
            </div>
        </div>
    </article>

    <section class="comentarios-producto">
        <h2>Comentarios ({{ $producto->comentarios->count() }})</h2>

        @forelse ($producto->comentarios as $comentario)
            <article>
                
                <!--TENGO QUE REVISAR COMO MUESTRA ESTO EL RATING, SINO MODIFICARLO PARA QUE APAREZCA COMO ANTES-->
            
                <x-rating :valor="$comentario->ranking" />
                <p><em>{{ $comentario->email }}</em> — <small>{{ $comentario->fecha_creacion?->format('d/m/Y H:i') }}</small></p>
                <p>{{ $comentario->comentario }}</p>
            </article>
        @empty
            <p>No hay comentarios para este producto aún.</p>
        @endforelse
    </section>
    <br>
    <section class="form-comentario">
        <h3>Dejar un comentario</h3>
        <form action="#" method="POST">
            @csrf
            <div>
                <label for="email_comentario">Email</label>
                <input type="email" id="email_comentario" name="email_comentario" placeholder="tumail@ejemplo.com" required>
            </div>
            <div>
                <label for="texto_comentario">Comentario:</label><br>
                <textarea id="texto_comentario" name="texto_comentario" rows="4" cols="50" placeholder="Escribe tu opinión sobre el producto..." required></textarea>
            </div>
            <div>
                <label for="ranking">Valoración (1 a 5)</label>
                <select id="ranking" name="ranking" required>
                    <option value="">Selecciona una puntuación</option>
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? 'estrella' : 'estrellas' }}</option>
                    @endfor
                </select>
            </div>

            <!--No esta habilitado el boton ya que no es necesario que funcione el envio del formulario-->
            <button type="submit" class="procesar" disabled>Enviar comentario</button>
        </form>
    </section>
</x-layouts.public>