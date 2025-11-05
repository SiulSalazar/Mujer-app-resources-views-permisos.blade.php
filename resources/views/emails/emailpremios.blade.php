<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premio Canjeado</title>
</head>
<body>
    <h2>Felicidades, {{ $usuario->nombre }}!</h2>
    <p>Has canjeado exitosamente el premio "{{ $premio->nombre }}".</p>
    <p>Los puntos necesarios han sido deducidos de tu cuenta.</p>

    <hr>

    <p>Detalles del premio:</p>
    <ul>
        <li>Nombre del premio: {{ $premio->nombre }}</li>
        <li>Descripción: {{ $premio->descripcion }}</li>
        <li>Puntos necesarios: {{ $premio->puntos }}</li>
        <li>Cantidad: {{ $premio->cant }}</li>
        <li>Categoría: {{ $premio->categoria }}</li>
    </ul>

    <p>Gracias por participar en nuestro programa de premios.</p>

    <p>Atentamente,</p>
    <p>Tu equipo de premios</p>
</body>
</html>