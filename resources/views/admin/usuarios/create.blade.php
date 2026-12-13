<x-layouts.admin title="Creación de Usuarios">
    <h1>Nuevo usuario</h1>

    <form action="{{ route('admin.usuarios.store') }}" method="POST">
        @csrf
        @include('admin.usuarios.form', ['textoBoton' => 'Crear usuario'])
    </form>
</x-layouts.admin>