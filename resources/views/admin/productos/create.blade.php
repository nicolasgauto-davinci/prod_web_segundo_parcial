<x-layouts.admin title="Creación de productos">
    <h1>Nuevo producto</h1>

    <form action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.productos.form', ['textoBoton' => 'Crear producto'])
    </form>
</x-layouts.admin>