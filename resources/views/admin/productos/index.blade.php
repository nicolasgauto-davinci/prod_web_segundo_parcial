<x-layouts.admin title="Gestión de Productos">
    <div>
        <h1>Gestión de Productos</h1>
        <a href="{{ route('admin.productos.create') }}" class="procesar">
            + Nuevo producto
        </a>
    </div>
    <form action="{{ route('admin.productos.index') }}" method="GET">
        <div>
            <label for="categoria_id">Categoría principal</label><br>
            <select name="categoria_id" id="categoria_id">
                <option value="">Todas</option>
                @foreach ($categoriasPadre as $padre)
                    <option value="{{ $padre->id }}" @selected(request('categoria_id') == $padre->id)>
                        {{ $padre->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="subcategoria_id">Subcategoría</label><br>
            <select name="subcategoria_id" id="subcategoria_id">
                <option value="">Todas</option>
                @foreach ($categoriasPadre as $padre)
                    <optgroup label="{{ $padre->nombre }}">
                        @foreach ($padre->subcategorias as $sub)
                            <option value="{{ $sub->id }}" @selected(request('subcategoria_id') == $sub->id)>
                                {{ $sub->nombre }}
                            </option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>
        <button type="submit" class="procesar">Filtrar</button>
        @if (request()->hasAny(['categoria_id', 'subcategoria_id']))
            <a href="{{ route('admin.productos.index') }}">Limpiar filtros</a>
        @endif
    </form>

    <table class="tablaProductos">
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Marca</th>
                <th>Precio</th>
                <th>Destacado</th>
                <th>Estado</th>
                <th>🖉</th>
                <th>Modificar estado</th>
                <th>Ver comentarios</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($productos as $producto)
                @php
                    $rutaImagen = str_starts_with($producto->imagen, 'productos/')
                        ? asset('storage/' . $producto->imagen)
                        : asset('img/' . $producto->imagen);
                @endphp
                <tr>
                    <td>
                        <img src="{{ $rutaImagen }}" alt="{{ $producto->nombre }}">
                    </td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->categoria->padre->nombre }} -> {{ $producto->categoria->nombre }}</td>
                    <td>{{ $producto->marca->nombre ?? 'Sin marca' }}</td>
                    <td>$ {{ number_format($producto->precio, 0, ',', '.') }}</td>
                    <td>{{ $producto->destacado ? 'Sí' : 'No' }}</td>
                    <td>{{ $producto->activo ? 'Activo' : 'Inactivo' }}</td>
                    <td><a href="{{ route('admin.productos.edit', $producto) }}">🖉</a></td>
                    <td>
                        <form action="{{ route('admin.productos.toggle', $producto) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="boton-admin">{{ $producto->activo ? 'Inactivar' : 'Activar' }}</button>
                        </form>
                    </td>
                    <td><a href="{{ route('admin.comentarios.index', ['producto_id' => $producto->id]) }}">Comentarios</a></td>
                </tr>
            @empty
                <tr>
                    <td>No hay productos para mostrar</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.admin>