<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Recicladores</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1000px;
            margin: 5px auto;
            padding: 5px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
            max-width: 150px; /* Ajusta este valor según sea necesario */
            word-wrap: break-word;
        }

        th {
            background-color: #f2f2f2;
        }

        img {
            max-width: 100%;
            max-height: 180px; /* Ajusta este valor según sea necesario */
            display: block;
            margin: auto;
        }

        /* Aplica un alto mínimo a las filas */
        tr {
            min-height: 220px; /* Ajusta este valor según sea necesario */
        }

        /* Estilo específico para las imágenes */
        .image-cell {
            width: 20%; /* Ajusta este valor según sea necesario */
        }
    </style>
</head>

<body>
    <div class="container">
        <h5>{{ $sector }}</h5>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Celular</th>
                    <th>Calle Principal</th>
                    <th>Calle Secundaria</th>
                    <th>Referencia</th>
                    <th>URL</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($solicitudes as $solicitud)
                <tr>
                    <td>{{ $solicitud->nombre }}</td>
                    <td>{{ $solicitud->Celular }}</td>
                    <td>{{ $solicitud->CallePrincipal }}</td>
                    <td>{{ $solicitud->CalleSecundaria }}</td>
                    <td>{{ $solicitud->Referencia }}</td>
                    <td><a href="{{ $solicitud->URL }}">{{ $solicitud->URL }}</a></td>
                    <td class="image-cell">
                        <img src= "{{ asset('storage/app/public/' . $solicitud->Foto) }}" alt="Foto de la solicitud">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>