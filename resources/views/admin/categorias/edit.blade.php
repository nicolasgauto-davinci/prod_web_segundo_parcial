<x-layouts.admin title="Modificar categoría">
    <h1>Modificar Categoria: {{ $categoria->nombre }}</h1>

    <form action="{{ route('admin.categorias.update', $categoria) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.categorias.form', ['textoBoton' => 'Guardar cambios'])
    </form>
</x-layouts.admin>