<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta desde el sitio</title>
</head>
<body>
    <h2>Nueva consulta recibida — {{ $nombreArea }}</h2>
    <p><strong>Nombre y apellido:</strong> {{ $datos['nombre'] }}</p>
    <p><strong>Email:</strong> {{ $datos['email'] }}</p>
    <p><strong>Teléfono:</strong> {{ $datos['telefono'] }}</p>
    <p><strong>Mensaje:</strong></p>
    <p>{{ $datos['comentario'] }}</p>
</body>
</html>