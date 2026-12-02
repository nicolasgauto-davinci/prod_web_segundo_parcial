<x-layouts.admin title="Creación de Marcas">
    <h1>Nueva marca</h1>
        
    <form action="{{ route('admin.marcas.store') }}" method="POST">
        @csrf
        @include('admin.marcas.form', ['textoBoton' => 'Crear marca'])
    </form>
</x-layouts.admin>