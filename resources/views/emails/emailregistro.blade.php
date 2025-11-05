<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            max-width: 600px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        p {
            margin-bottom: 10px;
        }

        .info {
            padding: 10px;
            background-color: #f9f9f9;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registro de Usuario</h1>
        <div class="info">
            <p>Estimado/a {{ $nombre }},</p>
            <p>Te damos la bienvenida a nuestro servicio de registro de usuario. A continuación, encontrarás los detalles necesarios para completar tu registro:</p>
            <p><strong>Nombre:</strong> {{ $nombre }}</p>
            <p><strong>Correo Electrónico:</strong> {{ $correo }}</p>
            <p><strong>Código de Autenticación:</strong> {{ $codigoTemporal }}</p>
            <p>Por favor, asegúrate de completar el registro utilizando la información proporcionada. Si tienes alguna pregunta o necesitas asistencia, no dudes en contactarnos.</p>
            <p>¡Gracias por confiar en nosotros!</p>
        </div>
    </div>
</body>
</html>