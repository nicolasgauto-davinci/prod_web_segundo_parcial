<x-layouts.admin title="Acceso denegado">
    <section class="error-403">
        <h1>403 — Acceso denegado</h1>
        <x-alert type="error" message="No tenés permisos para acceder a esta sección con tu perfil actual." />
        <p>
            <a href="{{ route('admin.dashboard') }}" class="procesar">Volver al panel</a>
            <a href="{{ route('home') }}" class="boton-admin">Ir al sitio público</a>
        </p>
    </section>
</x-layouts.admin>