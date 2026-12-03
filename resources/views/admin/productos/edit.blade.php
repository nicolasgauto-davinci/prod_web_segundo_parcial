<x-layouts.admin title="Modificar Producto">
    <h1>Modificar producto {{ $producto->nombre }}</h1>

    <form action="{{ route('admin.productos.update', $producto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.productos.form', ['textoBoton' => 'Actualizar producto'])
    </form>
</x-layouts.admin>