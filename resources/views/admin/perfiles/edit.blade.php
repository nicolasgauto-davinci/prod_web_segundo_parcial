<x-layouts.admin title="Modificar Perfil">
    <h1>Modificar perfil: {{ $perfil->nombre }}</h1>

    <form action="{{ route('admin.perfiles.update', $perfil) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.perfiles.form', ['textoBoton' => 'Guardar cambios'])
    </form>
</x-layouts.admin>