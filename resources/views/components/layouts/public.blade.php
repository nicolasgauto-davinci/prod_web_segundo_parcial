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
        <a href="{{ route('home') }}"><img class="logo" src="{{ asset('img/logo.jpg') }}" alt="Logo City Farmac"></a>
        <nav>
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('productos.index') }}">Productos</a>
            <a href="{{ route('contacto') }}">Contacto</a>
            @auth
                <a href="{{ route('admin.dashboard') }}">Panel Admin</a>
            @else
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a href="{{ route('register') }}">Registrarse</a>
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