<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comentario recibido</title>
</head>
<body>
    <h2>¡Gracias por tu opinión!</h2>
    <p>Recibimos tu comentario sobre el producto <strong>{{ $comentario->producto->nombre }}</strong>.</p>
    <p><strong>Valoración:</strong> {{ $comentario->ranking }} / 5</p>
    <p><strong>Tu comentario:</strong> {{ $comentario->comentario }}</p>
    <p>Nuestro equipo lo revisará a la brevedad antes de publicarlo en el sitio.</p>
    <p>Saludos,<br>City Farmac</p>
</body>
</html>