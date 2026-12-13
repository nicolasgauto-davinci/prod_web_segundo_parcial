<x-layouts.admin title="Gestión de Perfiles">
    <div>
        <h1>Gestión de Perfiles</h1>
        <a href="{{ route('admin.perfiles.create') }}" class="procesar">+ Nuevo perfil</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Secciones permitidas</th>
                <th>Usuarios</th>
                <th>Estado</th>
                <th>🖉</th>
                <th>Modificar estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($perfiles as $perfil)
                <tr>
                    <td>{{ $perfil->nombre }}</td>
                    <td>{{ $perfil->secciones->pluck('nombre')->join(', ') ?: 'Sin secciones' }}</td>
                    <td>{{ $perfil->usuarios_count }}</td>
                    <td>{{ $perfil->activo ? 'Activo' : 'Inactivo' }}</td>
                    <td><a href="{{ route('admin.perfiles.edit', $perfil) }}">🖉</a></td>
                    <td>
                        @if ($perfil->activo && $perfil->id === Auth::user()->perfil_id)
                            <small>Perfil actual</small>
                        @else
                            <form action="{{ route('admin.perfiles.toggle', $perfil) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="boton-admin">
                                    {{ $perfil->activo ? 'Inactivar' : 'Activar' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay perfiles cargados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.admin>