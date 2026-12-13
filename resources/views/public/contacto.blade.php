<x-layouts.public title="Contacto">
    <h1>Contacto</h1>
    <p>¿Tienes alguna pregunta? ¡Estamos aquí para ayudarte!</p>
    <form action="{{ route('contacto.enviar') }}" method="POST">
        @csrf
        <div>
            <label for="nombre">Nombre y apellido</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Nombre y apellido" required>
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="ejemplo@gmail.com" required>
        </div>
        <div>
            <label for="telefono">Teléfono</label>
            <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej: 1123456789" required>
        </div>
        <div>
            <label for="area">Área</label>
            <select id="area" name="area" required>
                <option value="">Selecciona un área</option>
                @foreach ($areas as $clave => $area)
                    <option value="{{ $clave }}" @selected(old('area') === $clave)>{{ $area['nombre'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="comentario">Comentario</label>
            <textarea id="comentario" name="comentario" rows="5" placeholder="Escribe tu mensaje aquí..." required>{{ old('comentario') }}</textarea>
        </div>

        <button type="submit" class="procesar">Enviar</button>
    </form>
</x-layouts.public>