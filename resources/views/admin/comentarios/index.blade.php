<x-layouts.admin title="Moderación de Comentarios">
    <h1>Moderación de Comentarios 
        @if ($productoFiltrado)
         — {{ $productoFiltrado->nombre }}
        @endif
    </h1>

    @if ($productoFiltrado)
        <p>
            <a href="{{ route('admin.comentarios.index') }}">Ver comentarios de todos los productos</a> |
            <a href="{{ route('admin.productos.index') }}">Volver a productos</a>
        </p>
    @endif

    <form action="{{ route('admin.comentarios.index') }}" method="GET">
        @if ($productoFiltrado)
            <input type="hidden" name="producto_id" value="{{ $productoFiltrado->id }}">
        @endif

        <div>
            <label for="estado">Estado</label><br>
            <select name="estado" id="estado">
                <option value="" @selected(! request()->filled('estado'))>Todos</option>
                <option value="activos" @selected(request('estado') === 'activos')>Activos (Aprobados)</option>
                <option value="inactivos" @selected(request('estado') === 'inactivos')>Inactivos (Pendientes)</option>
            </select>
        </div>

        <button type="submit" class="procesar">Filtrar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Comentario</th>
                <th>Mail</th>
                <th>Ranking</th>
                <th>Fecha</th>
                <th>IP</th>
                <th>Producto</th>
                <th>Estado</th>
                <th>🖉</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($comentarios as $comentario)
                <tr>
                    <td>{{ $comentario->comentario }}</td>
                    <td>{{ $comentario->email }}</td>
                    <td><x-rating :valor="$comentario->ranking" /></td>
                    <td>{{ $comentario->fecha_creacion?->format('d/m/Y H:i') }}</td>
                    <td>{{ $comentario->ip }}</td>
                    <td>{{ $comentario->producto->nombre }}</td>
                    <td>{{ $comentario->aprobado ? 'Aprobado' : 'Pendiente' }}</td>
                    <td>
                        <form action="{{ route('admin.comentarios.toggle', $comentario) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="boton-admin">{{ $comentario->aprobado ? 'Desaprobar' : 'Aprobar' }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td>No hay comentarios para mostrar</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts.admin>