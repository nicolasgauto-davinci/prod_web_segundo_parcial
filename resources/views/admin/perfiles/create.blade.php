<x-layouts.admin title="Creación de Perfiles">
    <h1>Nuevo perfil</h1>

    <form action="{{ route('admin.perfiles.store') }}" method="POST">
        @csrf
        @include('admin.perfiles.form', ['textoBoton' => 'Crear perfil'])
    </form>
</x-layouts.admin>