<div>
    <label for="nombre">Nombre del producto:</label><br>
    <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $producto->nombre ?? '') }}" maxlength="150" required><br>
</div>
<div>
    <label for="descripcion">Descripcion:</label><br>
    <input type="text" name="descripcion" id="descripcion" value="{{ old('descripcion', $producto->descripcion ?? '') }}" required><br>
</div>
<div>
    <label for="modelo">Modelo</label><br>
    <input type="text" name="modelo" id="modelo" value="{{ old('modelo', $producto->modelo ?? '') }}" maxlength="100" required><br>
</div>
<div>
    <label for="precio">Precio</label><br>
    <input type="number" name="precio" id="precio" value="{{ old('precio', $producto->precio ?? '') }}" step="0.01" min="0.01" required><br>
</div>
<div>
    <label for="categoria_id">Categoría</label><br>
    <select name="categoria_id" id="categoria_id" required>
        <option value="">Seleccione una subcategoría</option>
        @foreach($categoriasPadre as $padre)
            <optgroup label="{{ $padre->nombre }}">
                @foreach($padre->subcategorias as $sub)
                    <option value="{{ $sub->id }}" @selected(old('categoria_id', $producto->categoria_id ?? '') == $sub->id)>
                        {{ $sub->nombre }}
                    </option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
</div>
<div>
    <label for="marca_id">Marca</label><br>
    <select name="marca_id" id="marca_id" required>
        <option value="">Seleccione una marca</option>
        @foreach($marcas as $marca)
            <option value="{{ $marca->id }}" {{ old('marca_id', $producto->marca_id ?? '') == $marca->id ? 'selected' : '' }}>
                {{ $marca->nombre }}
            </option>
        @endforeach
    </select>
</div>
<div>
    <label for="imagen">Imagen</label><br>
    <input type="file" name="imagen" id="imagen" accept="image/*" @required(! isset($producto))><br>
</div>
<div>
    <label for="destacado">Destacado</label>
    <input type="checkbox" name="destacado" id="destacado" value="1" {{ old('destacado', $producto->destacado ?? false) ? 'checked' : '' }}><br>
</div>
<div>
    <button type="submit" class="procesar">{{ $textoBoton }}</button><br>
    <a href="{{ route('admin.productos.index') }}">Cancelar</a>
</div>
