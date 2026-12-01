<x-layouts.public title="Página no encontrada">
    <section class="error-404">
        <h1>404 — Página no encontrada</h1>
        <x-alert type="error" message="El producto o la página que buscás no existe o ya no está disponible." />
        <p>
            <a href="{{ route('home') }}" class="procesar">Volver al inicio</a>
            <a href="{{ route('productos.index') }}" class="procesar">Ver catálogo</a>
        </p>
    </section>
</x-layouts.public>