@php
    $padreSeleccionado = old('categoria_padre_id', $categoria->categoria_padre_id ?? $padrePreseleccionado ?? '');
@endphp

<div>
    <label for="categoria_padre_id">Categoria</label><br>
    <select name="categoria_padre_id" id="categoria_padre_id">
        <option value="">Nueva categoria padre</option>
        @foreach ($categoriasPadre as $padre)
            <option value="{{ $padre->id }}" @selected($padreSeleccionado == $padre->id)>{{ $padre->nombre }}</option>
        @endforeach
    </select>
</div>
<div>
    <label for="nombre">Nombre de la categoria</label><br>
    <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $categoria->nombre ?? '') }}" maxlength="100" required>
</div>
<div>
    <button type="submit" class="procesar">{{ $textoBoton }}</button>
    <a href="{{ route('admin.categorias.index', $padreSeleccionado ? ['padre_id' => $padreSeleccionado] : []) }}">Cancelar</a>
</div>