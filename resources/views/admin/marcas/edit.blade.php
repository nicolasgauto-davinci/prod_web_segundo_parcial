<x-layouts.admin title="Modificar Marca">
    <h1>Modificar marca {{ $marca->nombre }}</h1>

    <form action="{{ route('admin.marcas.update', $marca) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.marcas.form', ['textoBoton' => 'Actualizar marca'])
    </form>
</x-layouts.admin>