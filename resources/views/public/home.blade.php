<x-layouts.public title="Inicio">
    <h1>Productos Destacados</h1>

    <section class="productosDestacados">
        @forelse ($productos as $producto)
            <x-product-card :producto="$producto" />
        @empty
            <p>No hay productos para mostrar.</p>
        @endforelse
    </section>
</x-layouts.public>