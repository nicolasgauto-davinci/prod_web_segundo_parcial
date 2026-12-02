<x-layouts.admin title="Creación de Categorias">
    <h1>{{ $padrePreseleccionado ? 'Nueva subcategoria' : 'Nueva categoria' }}</h1>

    <form action="{{ route('admin.categorias.store') }}" method="POST">
        @csrf
        @include('admin.categorias.form', ['textoBoton' => 'Crear categoria'])
    </form>
</x-layouts.admin>