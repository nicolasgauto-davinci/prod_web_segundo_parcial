<x-layouts.admin title="Inicio">
    <h1>Panel de Administración</h1>
    <p>Bienvenido, {{ Auth::user()->nombre }} ({{ Auth::user()->perfil->nombre }})</p>

    <section class="grid-admin-home">
        @forelse ($menuAdmin ?? [] as $item)
            <a href="{{ route($item['ruta']) }}">Administrar {{ $item['nombre'] }}</a>
        @empty
            <p>Tu perfil no tiene secciones habilitadas.</p>
        @endforelse
    </section>
</x-layouts.admin>