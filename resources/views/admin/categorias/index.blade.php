<x-layouts.admin title="Gestión de Categorias">
    <div>
        <div>
            @if ($padreActual)
                <h1>Subcategorías de {{ $padreActual->nombre }}</h1>
                <p><a href="{{ route('admin.categorias.index') }}">Volver a categorias principales</a></p>
            @else
                <h1>Gestión de Categorías Principales</h1>
            @endif
        </div>
        <a href="{{ route('admin.categorias.create', $padreActual ? ['padre_id' => $padreActual->id] : []) }}" class="procesar">
            + {{ $padreActual ? 'Nueva subcategoría' : 'Nueva categoría' }}
        </a>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Categoría</th>
                <th>Estado</th>
                @if (!$padreActual)
                    <th>Subcategorías</th>
                @endif
                <th>🖉</th>
                <th>Modificar estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->id }}</td>
                    <td>{{ $categoria->nombre }}</td>
                    <td>{{ $categoria->activo ? 'Activa' : 'Inactiva' }}</td>
                    @if (!$padreActual)
                        <td>
                            <a href="{{ route('admin.categorias.index', ['padre_id' => $categoria->id]) }}">
                                Ver subcategorías ({{ $categoria->subcategorias_count }})
                            </a>
                        </td>
                    @endif
                    <td><a href="{{ route('admin.categorias.edit', $categoria) }}">🖉</a></td>
                    <td>
                        <form action="{{ route('admin.categorias.toggle', $categoria) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="boton-admin">{{  $categoria->activo ? 'Inactivar' : 'Activar' }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td>No hay categorias para mostrar</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.admin>