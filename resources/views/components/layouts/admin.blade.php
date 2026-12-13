<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'City Farmac' }} — City Farmac</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header>
        <a href="{{ route('admin.dashboard') }}"><img class="logo" src="{{ asset('img/logo.jpg') }}" alt="Logo City Farmac"></a>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Inicio</a>
            @foreach ($menuAdmin ?? [] as $item)
                <a href="{{ route($item['ruta']) }}">{{ $item['nombre'] }}</a>
            @endforeach
            <a href="{{ route('home') }}">Ver sitio público</a>
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="boton-admin">Cerrar Sesión ({{ Auth::user()->nombre }})</button>
                </form>
            @endauth
        </nav>
    </header>
    <main>
        <x-alert />
        {{ $slot }}
    </main>
    <footer>
        <p>© City Farmac {{ date('Y') }} Todos los derechos reservados</p>
    </footer>
</body>
</html>