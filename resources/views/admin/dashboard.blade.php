<x-layouts.admin title="Inicio">
    <h1>Panel de Administración</h1>
    <p>Bienvenido al panel de admin.</p>

    <section class="grid-admin-home">
        <a href="{{ route('admin.productos.index') }}">Administrar Productos</a>
        <a href="{{ route('admin.categorias.index') }}">Administrar Categorías</a>
        <a href="{{ route('admin.marcas.index') }}">Administrar Marcas</a>
        <a href="{{ route('admin.comentarios.index') }}">Moderar Comentarios</a>
    </section>
</x-layouts.admin>