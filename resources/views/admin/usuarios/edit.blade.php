<x-layouts.admin title="Modificar Usuario">
    <h1>Modificar usuario: {{ $usuario->nombre }}</h1>

    <form action="{{ route('admin.usuarios.update', $usuario) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.usuarios.form', ['textoBoton' => 'Guardar cambios'])
    </form>
</x-layouts.admin>