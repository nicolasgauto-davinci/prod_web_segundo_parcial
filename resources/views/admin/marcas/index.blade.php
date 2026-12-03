<x-layouts.admin title="Gestión de Marcas">
    <div>
        <h1>Gestión de Marcas</h1>
        <a href="{{ route('admin.marcas.create') }}" class="procesar">+ Nueva marca</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Estado</th>
                <th>🖉</th>
                <th>Modificar estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($marcas as $marca)
                <tr>
                    <td>{{ $marca->id }}</td>
                    <td>{{ $marca->nombre }}</td>
                    <td>{{ $marca->activo ? 'Activa' : 'Inactiva' }}</td>
                    <td><a href="{{ route('admin.marcas.edit', $marca) }}">🖉</a></td>
                    <td>
                        <form action="{{ route('admin.marcas.toggle', $marca) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="boton-admin">{{ $marca->activo ? 'Inactivar' : 'Activar' }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td>No hay marcas cargadas</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</x-layouts.admin>