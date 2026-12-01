<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Farmac Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header>
        <a href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('img/logo.jpg') }}" alt="Logo City Farmac">
        </a>
        <nav>
            <a href="{{ route('admin.dashboard') }}">Inicio</a>
            <a href="{{ route('admin.productos.index') }}">Productos</a>
            <a href="{{ route('admin.categorias.index') }}">Categorías</a>
            <a href="{{ route('admin.marcas.index') }}">Marcas</a>
            <a href="{{ route('admin.comentarios.index') }}">Comentarios</a>
            <a href="{{ route('home') }}">Ver sitio público</a>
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