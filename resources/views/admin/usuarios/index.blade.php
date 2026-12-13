<x-layouts.admin title="Gestión de Usuarios">
    <div>
        <h1>Gestión de Usuarios</h1>
        <a href="{{ route('admin.usuarios.create') }}" class="procesar">+ Nuevo usuario</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Perfil</th>
                <th>Estado</th>
                <th>🖉</th>
                <th>Modificar estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->nombre }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>
                        @if ($usuario->perfil)
                            {{ $usuario->perfil->nombre }}
                            @if (!$usuario->perfil->activo)
                                <small>(Perfil inactivo)</small>
                            @endif
                        @else
                            <em>Sin perfil asignado</em>
                        @endif
                    </td>
                    <td>{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</td>
                    <td><a href="{{ route('admin.usuarios.edit', $usuario) }}">🖉</a></td>
                    <td>
                        @if ($usuario->activo && $usuario->id === Auth::id())
                            <small>Usuario actual</small>
                        @else
                            <form action="{{ route('admin.usuarios.toggle', $usuario) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="boton-admin">
                                    {{ $usuario->activo ? 'Inactivar' : 'Activar' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay usuarios cargados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.admin>